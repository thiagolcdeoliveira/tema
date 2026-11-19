<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

$passwordrecovery = $PAGE->url->get_path() === '/login/forgot_password.php';
$bodyattributes = $OUTPUT->body_attributes($passwordrecovery ?
    ['minerva-login-body', 'minerva-password-recovery'] : ['minerva-login-body']);

$templatecontext = [
    'loginlanguagemenu' => (new \core\output\language_menu($PAGE))->export_for_action_menu($OUTPUT),
    'sitename' => format_string($SITE->shortname, true, [
        'context' => context_course::instance(SITEID),
        'escape' => false,
    ]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'passwordrecovery' => $passwordrecovery,
];

echo $OUTPUT->render_from_template('theme_minerva/login', $templatecontext);
