<?php
// This file is part of Moodle - https://moodle.org/

define('CLI_SCRIPT', true);
require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

[$options, $unrecognized] = cli_get_params([
    'help' => false,
    'dry-run' => false,
    'phase' => 'all',
], [
    'h' => 'help',
    'd' => 'dry-run',
    'p' => 'phase',
]);

if ($options['help']) {
    echo "Provision the approved E.A.T Pearson course architecture.\n\n";
    echo "php local/eatpearson/cli/provision.php [--dry-run] [--phase=all|categories|courses|qbanks]\n";
    exit(0);
}

try {
    $result = \local_eatpearson\local\provisioner::run((bool)$options['dry-run'], (string)$options['phase']);
    foreach ($result['messages'] as $message) {
        cli_writeln($message);
    }
    cli_writeln(json_encode(array_diff_key($result, ['messages' => true]), JSON_PRETTY_PRINT));
} catch (\Throwable $e) {
    cli_error($e->getMessage());
}
