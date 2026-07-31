<?php
// This file is part of Moodle - https://moodle.org/

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('courses', new admin_externalpage(
        'local_eatpearson',
        get_string('pluginname', 'local_eatpearson'),
        new moodle_url('/local/eatpearson/index.php'),
        'moodle/site:config'
    ));
}
