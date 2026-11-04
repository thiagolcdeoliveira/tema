<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

$minervapreviouslanguage = force_current_language('pt_br');

$passwordrecovery = $PAGE->url->get_path() === '/login/forgot_password.php';
$bodyattributes = $OUTPUT->body_attributes($passwordrecovery ?
    ['minerva-login-body', 'minerva-password-recovery'] : ['minerva-login-body']);

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, [
        'context' => context_course::instance(SITEID),
        'escape' => false,
    ]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'passwordrecovery' => $passwordrecovery,
];

try {
    echo $OUTPUT->render_from_template('theme_minerva/login', $templatecontext);
} finally {
    force_current_language($minervapreviouslanguage);
}
