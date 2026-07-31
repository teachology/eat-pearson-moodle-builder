<?php
// This file is part of Moodle - https://moodle.org/

define('CLI_SCRIPT', true);
require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');

[$options, $unrecognized] = cli_get_params([
    'help' => false,
    'destination' => $CFG->dataroot . '/eatpearson_backups',
], [
    'h' => 'help',
    'd' => 'destination',
]);
if ($options['help']) {
    echo "Back up all E.A.T Pearson courses after provisioning.\n";
    echo "php local/eatpearson/cli/backup_all.php --destination=/path\n";
    exit(0);
}

$destination = rtrim($options['destination'], DIRECTORY_SEPARATOR);
if (!is_dir($destination) && !mkdir($destination, 0770, true)) {
    cli_error('Cannot create destination: ' . $destination);
}
$courses = $DB->get_records_select('course', $DB->sql_like('idnumber', ':prefix'), ['prefix' => 'PED\\_%']);
foreach ($courses as $course) {
    $bc = new backup_controller(backup::TYPE_1COURSE, $course->id, backup::FORMAT_MOODLE,
        backup::INTERACTIVE_NO, backup::MODE_GENERAL, get_admin()->id);
    $bc->execute_plan();
    $results = $bc->get_results();
    if (!empty($results['backup_destination'])) {
        $name = 'EAT_' . clean_filename($course->shortname) . '_v1.0.mbz';
        $results['backup_destination']->copy_content_to($destination . DIRECTORY_SEPARATOR . $name);
        cli_writeln('Created ' . $name);
    }
    $bc->destroy();
}
