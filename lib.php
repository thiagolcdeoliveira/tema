<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the SCSS entrypoint compiled by Moodle for the Minerva theme.
 *
 * @param theme_config $theme The active theme configuration.
 * @return string
 */
function theme_minerva_get_main_scss_content(theme_config $theme): string {
    global $CFG;

    // A child theme still needs the complete Boost preset as its SCSS foundation.
    // Minerva is appended afterwards so its visual rules can safely override Boost.
    $boostpreset = $CFG->dirroot . '/theme/boost/scss/preset/default.scss';
    $minervapreset = $CFG->dirroot . '/theme/minerva/scss/preset/default.scss';
    $standard = $CFG->dirroot . '/theme/minerva/scss/preset/standard.scss';
    $native = $CFG->dirroot . '/theme/minerva/scss/preset/native.scss';
    $appearance = $CFG->dirroot . '/theme/minerva/scss/preset/appearance.scss';

    return file_get_contents($boostpreset) . PHP_EOL . file_get_contents($minervapreset) .
        PHP_EOL . file_get_contents($standard) . PHP_EOL . file_get_contents($native) .
        PHP_EOL . file_get_contents($appearance);
}

/**
 * Resolve the shared visual area for native pages, including secondary screens.
 *
 * This is presentation only: Moodle still owns access, forms and navigation.
 * Special-purpose layouts (popup, secure, embedded, print) keep their own shell.
 *
 * @param string $path Site-relative page path.
 * @param string $layout Moodle page layout.
 * @return string Empty for pages that already have a dedicated banner.
 */
function theme_minerva_get_page_area(string $path, string $layout): string {
    if (!in_array($layout, ['base', 'standard', 'course', 'coursecategory', 'incourse',
            'frontpage', 'admin', 'mycourses', 'mydashboard', 'mypublic', 'report'], true)) {
        return '';
    }
    if (in_array($path, ['/', '/index.php', '/my/', '/my/index.php',
            '/course/view.php', '/course/section.php', '/course/index.php',
            '/user/index.php', '/course/overview.php', '/badges/mybadges.php',
            '/badges/index.php', '/badges/badge.php'], true)) {
        return '';
    }
    $pages = [
        '/user/contactsitesupport.php' => 'support',
        '/theme/minerva/validate.php' => 'validation',
        '/my/courses.php' => 'catalog',
        '/course/search.php' => 'catalog',
    ];
    if (isset($pages[$path])) {
        return $pages[$path];
    }
    $areas = [
        '/admin/tool/lp/' => 'learning',
        '/user/' => 'account',
        '/login/' => 'account',
        '/message/' => 'communication',
        '/blog/' => 'communication',
        '/calendar/' => 'calendar',
        '/grade/' => 'grades',
        '/report/' => 'grades',
        '/reportbuilder/' => 'grades',
        '/mod/' => 'learning',
        '/badges/' => 'learning',
        '/contentbank/' => 'learning',
        '/question/' => 'learning',
        '/competency/' => 'learning',
        '/files/' => 'learning',
        '/search/' => 'catalog',
        '/tag/' => 'catalog',
        '/admin/' => 'management',
        '/course/' => 'management',
        '/group/' => 'management',
        '/enrol/' => 'management',
        '/backup/' => 'management',
        '/cohort/' => 'management',
    ];
    foreach ($areas as $prefix => $area) {
        if (strpos($path, $prefix) === 0) {
            return $area;
        }
    }
    return ['admin' => 'management', 'report' => 'grades', 'mypublic' => 'account',
        'mycourses' => 'catalog'][$layout] ?? 'learning';
}

/**
 * Check whether a module offers a learner submission or response.
 *
 * @param cm_info $cm The course module.
 * @param string|null $forumtype The configured forum type, when applicable.
 * @return bool Whether the module offers a submission or response.
 */
function theme_minerva_activity_accepts_response(cm_info $cm, ?string $forumtype = null): bool {
    global $CFG;

    if ($cm->modname === 'assign') {
        require_once($CFG->dirroot . '/mod/assign/locallib.php');
        $assignment = new assign($cm->context, $cm, $cm->get_course());
        return $assignment->is_any_submission_plugin_enabled();
    }

    if ($cm->modname === 'forum') {
        return $forumtype !== null && $forumtype !== 'news';
    }

    return in_array($cm->modname, ['choice', 'data', 'feedback', 'glossary', 'quiz', 'wiki', 'workshop'], true);
}
