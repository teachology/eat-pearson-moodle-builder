<?php
// This file is part of Moodle - https://moodle.org/

namespace local_eatpearson\local;

use context_module;
use core_course_category;
use stdClass;

 defined('MOODLE_INTERNAL') || die();

/** Idempotent provisioner for the approved E.A.T Pearson architecture. */
final class provisioner {
    private const MARKER = '<!-- local_eatpearson:v1 -->';
    public const PHASE_ALL = 'all';
    public const PHASE_CATEGORIES = 'categories';
    public const PHASE_COURSES = 'courses';
    public const PHASE_QBANKS = 'qbanks';

    /** Return environment checks before provisioning. */
    public static function preflight(): array {
        global $CFG, $DB;

        $checks = [];
        $dbman = $DB->get_manager();
        $checks[] = [
            'label' => 'Moodle version',
            'ok' => $CFG->version >= 2026042000,
            'detail' => (string)$CFG->version,
        ];
        $checks[] = [
            'label' => 'Topics course format',
            'ok' => is_readable($CFG->dirroot . '/course/format/topics/lib.php'),
            'detail' => is_readable($CFG->dirroot . '/course/format/topics/lib.php') ? 'Available' : 'Not available',
        ];
        $qbankmoduleid = $DB->get_field('modules', 'id', ['name' => 'qbank']);
        $checks[] = [
            'label' => 'Question bank module',
            'ok' => !empty($qbankmoduleid),
            'detail' => $qbankmoduleid ? 'Installed; module ID ' . $qbankmoduleid : 'Not installed or not registered',
        ];
        foreach (['course_categories', 'course', 'course_sections', 'qbank', 'question_categories'] as $tablename) {
            $table = new \xmldb_table($tablename);
            $checks[] = [
                'label' => 'Database table: ' . $tablename,
                'ok' => $dbman->table_exists($table),
                'detail' => $dbman->table_exists($table) ? 'Available' : 'Missing',
            ];
        }
        return $checks;
    }

    /** Create or update the architecture. */
    public static function run(bool $dryrun = false, string $phase = self::PHASE_ALL): array {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->dirroot . '/course/modlib.php');
        require_once($CFG->dirroot . '/question/editlib.php');

        $validphases = [self::PHASE_ALL, self::PHASE_CATEGORIES, self::PHASE_COURSES, self::PHASE_QBANKS];
        if (!in_array($phase, $validphases, true)) {
            throw new \invalid_parameter_exception('Unknown provisioning phase: ' . $phase);
        }

        $data = architecture::get();
        $result = [
            'phase' => $phase,
            'categories' => 0,
            'courses' => 0,
            'sections' => 0,
            'questionbanks' => 0,
            'questioncategories' => 0,
            'messages' => [],
        ];
        $categoryids = [];

        // Categories are always resolved because courses depend on them.
        if ($phase !== self::PHASE_QBANKS) {
            foreach ($data['categories'] as $categorydata) {
                self::provision_category($categorydata, $categoryids, $result, $dryrun);
            }
        } else {
            foreach ($data['categories'] as $categorydata) {
                $existing = $DB->get_record('course_categories', ['idnumber' => $categorydata['idnumber']]);
                if ($existing) {
                    $categoryids[$categorydata['idnumber']] = (int)$existing->id;
                }
            }
        }

        if ($phase === self::PHASE_CATEGORIES) {
            return $result;
        }

        foreach ($data['courses'] as $coursedata) {
            if ($phase === self::PHASE_QBANKS) {
                if (empty($coursedata['bankpaths'])) {
                    continue;
                }
                self::provision_questionbank($coursedata, $result, $dryrun);
                continue;
            }

            self::provision_course($coursedata, $categoryids, $result, $dryrun);
            if ($phase === self::PHASE_ALL && !empty($coursedata['bankpaths'])) {
                self::provision_questionbank($coursedata, $result, $dryrun);
            }
        }

        return $result;
    }

    /** Create or update one course category. */
    private static function provision_category(array $categorydata, array &$categoryids, array &$result, bool $dryrun): void {
        global $DB;

        $step = 'course category "' . $categorydata['name'] . '" [' . $categorydata['idnumber'] . ']';
        try {
            $parentid = empty($categorydata['parent']) ? 0 : ($categoryids[$categorydata['parent']] ?? 0);
            if (!empty($categorydata['parent']) && !$parentid) {
                throw new \RuntimeException('Parent category was not resolved: ' . $categorydata['parent']);
            }
            $existing = $DB->get_record('course_categories', ['idnumber' => $categorydata['idnumber']]);
            if (!$existing) {
                if ($dryrun) {
                    $categoryids[$categorydata['idnumber']] = 0;
                    $result['categories']++;
                    $result['messages'][] = 'Would create category: ' . $categorydata['name'];
                    return;
                }
                $category = core_course_category::create([
                    'name' => $categorydata['name'],
                    'idnumber' => $categorydata['idnumber'],
                    'parent' => $parentid,
                    'visible' => (int)$categorydata['visible'],
                    'description' => self::MARKER . ' Provisioned by E.A.T Pearson Course Builder.',
                    'descriptionformat' => FORMAT_HTML,
                ]);
                $categoryids[$categorydata['idnumber']] = (int)$category->id;
                $result['messages'][] = 'Created category: ' . $categorydata['name'];
            } else {
                $categoryids[$categorydata['idnumber']] = (int)$existing->id;
                if (!$dryrun) {
                    $category = core_course_category::get($existing->id, MUST_EXIST, true);
                    $category->update([
                        'name' => $categorydata['name'],
                        'parent' => $parentid,
                        'visible' => (int)$categorydata['visible'],
                    ]);
                }
                $result['messages'][] = 'Verified category: ' . $categorydata['name'];
            }
            $result['categories']++;
        } catch (\Throwable $e) {
            throw self::step_exception($step, $e);
        }
    }

    /** Create or update one course and its sections. */
    private static function provision_course(array $coursedata, array $categoryids, array &$result, bool $dryrun): void {
        global $DB;

        $step = 'course "' . $coursedata['fullname'] . '" [' . $coursedata['shortname'] . ']';
        try {
            $categoryid = $categoryids[$coursedata['category']] ?? 0;
            if (!$categoryid && !$dryrun) {
                throw new \RuntimeException('Missing target category: ' . $coursedata['category']);
            }

            $coursebyidnumber = $DB->get_record('course', ['idnumber' => $coursedata['idnumber']]);
            $coursebyshortname = $DB->get_record('course', ['shortname' => $coursedata['shortname']]);
            if ($coursebyidnumber && $coursebyshortname && (int)$coursebyidnumber->id !== (int)$coursebyshortname->id) {
                throw new \RuntimeException(
                    'Course identity collision: idnumber ' . $coursedata['idnumber'] .
                    ' belongs to course ID ' . $coursebyidnumber->id . ', while shortname ' .
                    $coursedata['shortname'] . ' belongs to course ID ' . $coursebyshortname->id . '.'
                );
            }
            $course = $coursebyidnumber ?: $coursebyshortname;
            $isnew = !$course;
            if ($dryrun) {
                $result['courses']++;
                $result['sections'] += count($coursedata['sections']);
                $result['messages'][] = ($isnew ? 'Would create course: ' : 'Would verify course: ') . $coursedata['fullname'];
                return;
            }

            if ($isnew) {
                $courseinfo = (object)[
                    'fullname' => $coursedata['fullname'],
                    'shortname' => $coursedata['shortname'],
                    'idnumber' => $coursedata['idnumber'],
                    'category' => $categoryid,
                    'summary' => self::MARKER . '<p>' . s($coursedata['summary']) . '</p>',
                    'summaryformat' => FORMAT_HTML,
                    'format' => 'topics',
                    'visible' => (int)$coursedata['visible'],
                    'enablecompletion' => 1,
                    'newsitems' => 5,
                    'showgrades' => 1,
                    'groupmode' => 0,
                    'groupmodeforce' => 0,
                    'startdate' => usergetmidnight(time()),
                    'enddate' => 0,
                    'lang' => 'en',
                ];
                $course = create_course($courseinfo);
                $result['messages'][] = 'Created course: ' . $coursedata['fullname'];
            } else {
                $update = (object)[
                    'id' => $course->id,
                    'fullname' => $coursedata['fullname'],
                    'shortname' => $coursedata['shortname'],
                    'idnumber' => $coursedata['idnumber'],
                    'category' => $categoryid,
                    'visible' => (int)$coursedata['visible'],
                    'format' => 'topics',
                    'enablecompletion' => 1,
                ];
                update_course($update);
                $course = $DB->get_record('course', ['id' => $course->id], '*', MUST_EXIST);
                $result['messages'][] = 'Verified course: ' . $coursedata['fullname'];
            }
            $result['courses']++;

            $sections = $coursedata['sections'];
            if (count($sections) > 1) {
                course_create_sections_if_missing($course->id, range(1, count($sections) - 1));
            }
            course_create_sections_if_missing($course->id, 0);
            foreach ($sections as $sectionnum => $sectiondata) {
                $section = $DB->get_record('course_sections', [
                    'course' => $course->id,
                    'section' => $sectionnum,
                ], '*', MUST_EXIST);
                $generated = empty($section->summary) || str_contains((string)$section->summary, self::MARKER);
                if ($isnew || $generated) {
                    $sectionupdate = (object)[
                        'id' => $section->id,
                        'name' => $sectiondata['name'],
                        'summary' => self::MARKER . '<p>' . s($sectiondata['summary']) . '</p>' . self::lesson_blueprint(),
                        'summaryformat' => FORMAT_HTML,
                        'visible' => (int)$sectiondata['visible'],
                        'timemodified' => time(),
                    ];
                    $sectioncolumns = $DB->get_columns('course_sections');
                    foreach (array_keys(get_object_vars($sectionupdate)) as $field) {
                        if ($field !== 'id' && !isset($sectioncolumns[$field])) {
                            unset($sectionupdate->{$field});
                        }
                    }
                    $DB->update_record('course_sections', $sectionupdate);
                }
                $result['sections']++;
            }
            rebuild_course_cache($course->id, true);
        } catch (\Throwable $e) {
            throw self::step_exception($step, $e);
        }
    }

    /** Create or update one dedicated question-bank activity and taxonomy. */
    private static function provision_questionbank(array $coursedata, array &$result, bool $dryrun): void {
        global $DB;

        $step = 'question bank for "' . $coursedata['fullname'] . '" [' . $coursedata['shortname'] . ']';
        try {
            $course = $DB->get_record('course', ['idnumber' => $coursedata['idnumber']]);
            if (!$course) {
                $course = $DB->get_record('course', ['shortname' => $coursedata['shortname']]);
            }
            if (!$course) {
                throw new \RuntimeException('The master-bank course does not exist. Run the Courses and sections phase first.');
            }
            if ($dryrun) {
                $result['questionbanks']++;
                $result['questioncategories'] += count($coursedata['bankpaths']);
                $result['messages'][] = 'Would create or verify question bank: ' . $coursedata['fullname'];
                return;
            }
            $qbankmodule = $DB->get_record('modules', ['name' => 'qbank']);
            if (!$qbankmodule) {
                throw new \RuntimeException('The core qbank activity module is not installed or registered.');
            }

            $cmid = self::ensure_qbank_activity($course, $coursedata['fullname'], (int)$qbankmodule->id);
            $result['questionbanks']++;
            $context = context_module::instance($cmid);
            $defaultcategory = question_get_default_category($context->id, true);
            foreach ($coursedata['bankpaths'] as $path) {
                self::ensure_question_category_path($context->id, $defaultcategory->id, $path);
                $result['questioncategories']++;
            }
            rebuild_course_cache($course->id, true);
            $result['messages'][] = 'Verified question bank: ' . $coursedata['fullname'];
        } catch (\Throwable $e) {
            throw self::step_exception($step, $e);
        }
    }

    /** Standard lesson blueprint embedded in topic summaries. */
    private static function lesson_blueprint(): string {
        return '<div class="alert alert-light border mt-2"><strong>Lesson blueprint:</strong> outcomes; prerequisite retrieval; explanation; guided practice; independent practice; practical/application; exam practice; mastery quiz; reflection.</div>';
    }

    /** Ensure one Moodle Question bank activity exists in a master-bank course. */
    private static function ensure_qbank_activity(stdClass $course, string $fullname, int $moduleid): int {
        global $DB;

        if ($moduleid <= 0) {
            throw new \RuntimeException('The qbank activity module ID could not be resolved from the modules table.');
        }

        $sql = "SELECT cm.id
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'qbank'
                  JOIN {qbank} qb ON qb.id = cm.instance
                 WHERE cm.course = :courseid
              ORDER BY cm.id ASC";
        $cmid = $DB->get_field_sql($sql, ['courseid' => $course->id], IGNORE_MULTIPLE);
        if ($cmid) {
            return (int)$cmid;
        }

        $moduleinfo = (object)[
            'module' => $moduleid,
            'modulename' => 'qbank',
            'course' => $course->id,
            'section' => 0,
            'name' => $fullname,
            'type' => \core_question\local\bank\question_bank_helper::TYPE_STANDARD,
            'intro' => self::MARKER . '<p>Dedicated question bank activity for reviewed and approved questions.</p>',
            'introformat' => FORMAT_HTML,
            'visible' => 0,
            'visibleoncoursepage' => 0,
            'cmidnumber' => '',
            'groupmode' => 0,
            'groupingid' => 0,
            'availability' => null,
            'completion' => COMPLETION_TRACKING_NONE,
            'completionview' => 0,
            'completionexpected' => 0,
            'showdescription' => 0,
            'completionpassgrade' => 0,
            'completiongradeitemnumber' => null,
        ];
        $created = add_moduleinfo($moduleinfo, $course);
        if (empty($created->coursemodule)) {
            throw new \RuntimeException('Moodle did not return a course-module ID after creating the qbank activity.');
        }
        return (int)$created->coursemodule;
    }

    /** Ensure a nested question-category path in one qbank module context. */
    private static function ensure_question_category_path(int $contextid, int $rootid, array $path): int {
        global $DB;

        $parentid = $rootid;
        $columns = $DB->get_columns('question_categories');
        foreach ($path as $name) {
            $existing = $DB->get_record('question_categories', [
                'contextid' => $contextid,
                'parent' => $parentid,
                'name' => $name,
            ]);
            if ($existing) {
                $parentid = (int)$existing->id;
                continue;
            }
            $record = (object)[
                'name' => $name,
                'contextid' => $contextid,
                'info' => self::MARKER . ' Approved E.A.T taxonomy category.',
                'infoformat' => FORMAT_HTML,
                'stamp' => make_unique_id_code(),
                'parent' => $parentid,
                'sortorder' => 999,
                'idnumber' => 'EAT-' . substr(sha1($contextid . '|' . $parentid . '|' . $name), 0, 24),
            ];
            foreach (array_keys(get_object_vars($record)) as $field) {
                if (!isset($columns[$field])) {
                    unset($record->{$field});
                }
            }
            $parentid = (int)$DB->insert_record('question_categories', $record);
        }
        return $parentid;
    }

    /** Add precise provisioning context while retaining the original exception. */
    private static function step_exception(string $step, \Throwable $e): \RuntimeException {
        $detail = $e->getMessage();
        if (property_exists($e, 'debuginfo') && !empty($e->debuginfo)) {
            $detail .= ' | Debug: ' . $e->debuginfo;
        }
        return new \RuntimeException('Provisioning failed during ' . $step . ': ' . $detail, 0, $e);
    }
}
