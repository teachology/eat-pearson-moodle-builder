<?php
// This file is part of Moodle - https://moodle.org/

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

require_login();
require_capability('moodle/site:config', context_system::instance());
admin_externalpage_setup('local_eatpearson');

$action = optional_param('action', '', PARAM_ALPHA);
$phase = optional_param('phase', \local_eatpearson\local\provisioner::PHASE_ALL, PARAM_ALPHA);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

$PAGE->set_title(get_string('heading', 'local_eatpearson'));
$PAGE->set_heading(get_string('heading', 'local_eatpearson'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('heading', 'local_eatpearson'));
echo html_writer::tag('p', get_string('intro', 'local_eatpearson'));

$checks = \local_eatpearson\local\provisioner::preflight();
echo $OUTPUT->heading('Preflight checks', 3);
echo html_writer::start_tag('ul');
$preflightok = true;
foreach ($checks as $check) {
    $preflightok = $preflightok && $check['ok'];
    $status = $check['ok'] ? 'PASS' : 'FAIL';
    echo html_writer::tag('li', s($status . ' — ' . $check['label'] . ': ' . $check['detail']));
}
echo html_writer::end_tag('ul');

if ($action === 'run' && $confirm && confirm_sesskey()) {
    try {
        $result = \local_eatpearson\local\provisioner::run(false, $phase);
        echo $OUTPUT->notification(get_string('completed', 'local_eatpearson'), 'notifysuccess');
        echo html_writer::tag('p', 'Completed phase: ' . s($result['phase']));
        echo html_writer::start_tag('ul');
        foreach ($result['messages'] as $message) {
            echo html_writer::tag('li', s($message));
        }
        echo html_writer::end_tag('ul');
        echo html_writer::tag('p', 'Created/updated: ' . $result['categories'] . ' categories, ' .
            $result['courses'] . ' courses, ' . $result['sections'] . ' sections, ' .
            $result['questionbanks'] . ' question bank activities and ' .
            $result['questioncategories'] . ' approved classification paths.');
    } catch (\Throwable $e) {
        echo $OUTPUT->notification('The builder stopped safely. ' . s($e->getMessage()), 'notifyproblem');
        echo html_writer::tag('p', 'Anything completed before the failed item remains available. Correct the reported issue, then rerun the same phase; the builder will resume without deleting content.');
    }
}

$data = \local_eatpearson\local\architecture::get();
echo html_writer::tag('p', 'Preview: ' . count($data['categories']) . ' categories and ' . count($data['courses']) . ' course shells.');

if (!$preflightok) {
    echo $OUTPUT->notification('One or more preflight checks failed. Correct them before running the builder.', 'notifyproblem');
} else {
    $buttons = [
        \local_eatpearson\local\provisioner::PHASE_CATEGORIES => 'Step 1 — Categories only',
        \local_eatpearson\local\provisioner::PHASE_COURSES => 'Step 2 — Courses and sections',
        \local_eatpearson\local\provisioner::PHASE_QBANKS => 'Step 3 — Question banks and taxonomy',
        \local_eatpearson\local\provisioner::PHASE_ALL => 'Run all steps',
    ];
    foreach ($buttons as $buttonphase => $label) {
        $url = new moodle_url('/local/eatpearson/index.php', [
            'action' => 'run',
            'phase' => $buttonphase,
            'confirm' => 1,
            'sesskey' => sesskey(),
        ]);
        echo $OUTPUT->single_button($url, $label, 'post');
    }
}

echo $OUTPUT->footer();
