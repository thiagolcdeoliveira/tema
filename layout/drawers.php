<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

global $DB, $COURSE;

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/enrollib.php');

// Minerva keeps activity navigation in the page content. Do not generate
// Moodle's additional fixed navigation footer over that content.
if ($PAGE->cm !== null) {
    $PAGE->set_show_navigation_footer(false);
}

$addblockbutton = $OUTPUT->addblockbutton();

if (isloggedin()) {
    // Keep Moodle's course index available through its toggle, but do not let it
    // cover the permanent Minerva navigation when a course opens.
    $courseindexopen = false;
    $blockdraweropen = (get_user_preferences('drawer-open-block') == true);
} else {
    $courseindexopen = false;
    $blockdraweropen = false;
}

$pagepath = $PAGE->url->get_path();
$isactivitysettings = $pagepath === '/course/modedit.php';
$extraclasses = ['uses-drawers', 'minerva-app'];
if ($isactivitysettings) {
    $extraclasses[] = 'minerva-activity-settings';
}
if ($pagepath === '/my/indexsys.php') {
    $extraclasses[] = 'minerva-default-dashboard';
}
$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
if (!$hasblocks) {
    $blockdraweropen = false;
}

$courseindex = core_course_drawer();
if (!$courseindex) {
    $courseindexopen = false;
} else if ($courseindexopen) {
    $extraclasses[] = 'drawer-open-index';
}

$bodyattributes = $OUTPUT->body_attributes($extraclasses);
$forceblockdraweropen = $OUTPUT->firstview_fakeblocks();

$secondarynavigation = false;
$overflow = '';
if ($PAGE->has_secondary_navigation()) {
    // The catalogue's Category tab returns to its landing page. Individual
    // category cards retain their native URLs and filtering.
    if ($PAGE->pagelayout === 'coursecategory' || $PAGE->context->contextlevel === CONTEXT_COURSECAT) {
        $categorytab = $PAGE->secondarynav->find('categorymain', navigation_node::TYPE_CONTAINER);
        if ($categorytab) {
            $categorytab->action = new moodle_url('/course/index.php');
        }
    }
    $tablistnav = $PAGE->has_tablist_secondary_navigation();
    $moremenu = new \core\navigation\output\more_menu($PAGE->secondarynav, 'nav-tabs', true, $tablistnav);
    $secondarynavigation = $moremenu->export_for_template($OUTPUT);
    $overflowdata = $PAGE->secondarynav->get_overflow_menu_data();
    if (!is_null($overflowdata)) {
        $overflow = $overflowdata->export_for_template($OUTPUT);
    }
}

$primary = new core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);
$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;
$headercontent = $PAGE->activityheader->export_for_template($renderer);

if ($pagepath === '/admin/settings.php' && $PAGE->url->get_param('section') === 'frontpagesettings') {
    $extraclasses[] = 'minerva-frontpage-settings';
    $bodyattributes = $OUTPUT->body_attributes($extraclasses);
}
if ($pagepath === '/mod/assign/view.php' && $headercontent) {
    $headercontent['minervaassignment'] = true;
    if ($PAGE->pagetype === 'mod-assign-view') {
        foreach ($PAGE->get_header_actions() as $action) {
            if (strpos($action, 'toggle-manual-completion') !== false) {
                $fragment = new \theme_minerva\output\html_fragment($action);
                $button = $fragment->first('.//button[@data-action="toggle-manual-completion"]');
                if ($button) {
                    $label = trim($button->textContent);
                    $button->setAttribute('title', $label);
                    if (!$button->hasAttribute('aria-label')) {
                        $button->setAttribute('aria-label', $label);
                    }
                }
                $headercontent['assignmentcompletion'] = $fragment->contents();
                break;
            }
        }
    }
}
$isforumsettings = $pagepath !== '/mod/forum/view.php' &&
    (strpos($pagepath, '/mod/forum/') === 0 || strpos($PAGE->pagetype, 'mod-forum-') === 0);
$isassignmentsettings = ($isactivitysettings && strpos($PAGE->pagetype, 'mod-assign-') === 0) ||
    in_array($pagepath, ['/mod/assign/overrides.php', '/mod/assign/overrideedit.php'], true);
$iscertificatesettings = ($isactivitysettings && $PAGE->pagetype === 'mod-customcert-mod') ||
    in_array($pagepath, [
        '/mod/customcert/edit.php', '/mod/customcert/edit_element.php',
        '/mod/customcert/load_template.php', '/mod/customcert/verify_certificate.php',
    ], true);
$isactivitymanagement = in_array($pagepath, [
    '/mod/book/edit.php', '/mod/book/tool/importhtml/index.php', '/mod/book/view.php',
    '/mod/data/field.php', '/mod/data/templates.php', '/mod/data/preset.php', '/mod/h5pactivity/report.php',
    '/mod/workshop/allocation.php', '/mod/workshop/assessment.php', '/mod/workshop/editform.php',
    '/mod/workshop/switchphase.php', '/mod/workshop/submission.php',
], true);
if (($isactivitysettings || $iscertificatesettings || $isactivitymanagement) && $headercontent && empty($headercontent['completion']) &&
        empty($headercontent['additional_items']) && empty($headercontent['description'])) {
    $headercontent['minervaempty'] = true;
}
if ($isforumsettings || $isassignmentsettings) {
    $extraclasses[] = $isforumsettings ? 'minerva-forum-settings' : 'minerva-assignment-settings';
    $bodyattributes = $OUTPUT->body_attributes($extraclasses);
    if ($headercontent && empty($headercontent['completion']) &&
            empty($headercontent['additional_items'])) {
        $headercontent['minervaempty'] = true;
    }
}
// Messaging and other Moodle pages may request the mydashboard layout. Only
// the actual dashboard route may render the custom dashboard content.
$ismydashboard = $PAGE->pagelayout === 'mydashboard' &&
    in_array($pagepath, ['/my/', '/my/index.php'], true);
$iscoursecategory = $PAGE->pagelayout === 'coursecategory';
// All category destinations, including the links under More, share the same
// navigation surface. Use their context instead of listing individual routes.
$iscatalogpage = $iscoursecategory || $PAGE->context->contextlevel === CONTEXT_COURSECAT;
if ($iscatalogpage) {
    $extraclasses[] = 'minerva-catalog-page';
    $bodyattributes = $OUTPUT->body_attributes($extraclasses);
}
$iscoursecategoryroot = $pagepath === '/course/index.php' && $iscoursecategory &&
    !(int)$PAGE->url->get_param('categoryid');
$catalogcourses = [];
$catalogcategories = [];
$dashboardcourses = [];
$dashboardfeatured = [];
$dashboardstats = [];
$iscoursepage = $PAGE->pagelayout === 'course' && !empty($COURSE->id) && (int)$COURSE->id !== SITEID;
$courseheaderactions = $iscoursepage ? $PAGE->get_header_actions() : [];
$coursebulkaction = '';
foreach ($courseheaderactions as $index => $action) {
    if (str_contains($action, 'data-for="enableBulk"')) {
        $coursebulkaction = $action;
        unset($courseheaderactions[$index]);
        break;
    }
}
$iscoursesection = $iscoursepage && $PAGE->url->get_path() === '/course/section.php';
$coursesectiontabs = [];
if ($iscoursesection) {
    // Section pages expose an empty native secondary menu. Render the course
    // destinations explicitly so opening a module does not make the tabs vanish.
    $secondarynavigation = false;
    $coursesectiontabs = [
        ['label' => get_string('tabcourse', 'theme_minerva'),
            'url' => (new moodle_url('/course/view.php', ['id' => $COURSE->id]))->out(false), 'active' => true],
        ['label' => get_string('tabparticipants', 'theme_minerva'),
            'url' => (new moodle_url('/user/index.php', ['id' => $COURSE->id]))->out(false)],
        ['label' => get_string('tabgrades', 'theme_minerva'),
            'url' => (new moodle_url('/grade/report/index.php', ['id' => $COURSE->id]))->out(false)],
        ['label' => get_string('tabactivities', 'theme_minerva'),
            'url' => (new moodle_url('/course/overview.php', ['id' => $COURSE->id]))->out(false)],
        ['label' => get_string('tabcompetencies', 'theme_minerva'),
            'url' => (new moodle_url('/admin/tool/lp/coursecompetencies.php', ['courseid' => $COURSE->id]))->out(false)],
    ];
}
$coursehero = false;
$coursemodules = [];
$activecoursemodulename = '';
$coursematerials = [];
$coursehelp = false;
$isusergradereport = $PAGE->url->get_path() === '/grade/report/user/index.php' &&
    !empty($COURSE->id) && (int)$COURSE->id !== SITEID;
$gradehero = false;
$municipalhero = false;
$pagesection = false;
$cataloghero = [
    'title' => get_string('catalogtitle', 'theme_minerva'),
    'description' => get_string('catalogintro', 'theme_minerva'),
];
$dashboardhero = [
    'title' => get_string('hellouser', 'theme_minerva', $USER->firstname),
    'description' => get_string('dashboardwelcome', 'theme_minerva') . ' ' .
        get_string('dashboardmessage', 'theme_minerva'),
];

$getcourseimageurl = static function($course): string {
    $courseelement = $course instanceof core_course_list_element ? $course : new core_course_list_element($course);
    foreach ($courseelement->get_course_overviewfiles() as $file) {
        if ($file->is_valid_image()) {
            return moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                null,
                $file->get_filepath(),
                $file->get_filename()
            )->out(false);
        }
    }
    return (new moodle_url('/theme/minerva/pix/login-hero.png'))->out(false);
};

if ($iscoursecategoryroot) {
    $categorycounts = [];
    foreach (core_course_category::get(0)->get_courses(['recursive' => true, 'summary' => true]) as $catalogcourse) {
        $category = $DB->get_record('course_categories', ['id' => $catalogcourse->category], 'id,name', MUST_EXIST);
        $categoryid = (int)$category->id;
        if (!isset($categorycounts[$categoryid])) {
            $categorycounts[$categoryid] = ['name' => format_string($category->name), 'count' => 0,
                'url' => (new moodle_url('/course/index.php', ['categoryid' => $categoryid]))->out(false)];
        }
        $categorycounts[$categoryid]['count']++;
        $catalogcourses[] = [
            'name' => format_string($catalogcourse->fullname),
            'url' => (new moodle_url('/course/view.php', ['id' => $catalogcourse->id]))->out(false),
            'imageurl' => $getcourseimageurl($catalogcourse),
            'summary' => shorten_text(trim(strip_tags($catalogcourse->summary)), 170),
            'category' => format_string($category->name),
            'categoryurl' => (new moodle_url('/course/index.php', ['categoryid' => $category->id]))->out(false),
        ];
    }
    $catalogcategories = array_values($categorycounts);
}

if ($isusergradereport && isloggedin() && !isguestuser()) {
    $reportuserid = (int)$PAGE->url->get_param('userid') ?: (int)$USER->id;
    // The report itself is responsible for access control. Only render extra
    // personal data for the signed-in user, or when the viewer may see grades.
    if ($reportuserid === (int)$USER->id ||
            has_capability('moodle/grade:viewall', context_course::instance($COURSE->id))) {
        $reportuser = $DB->get_record('user', ['id' => $reportuserid], 'id,firstname,lastname,email');
        $coursegradeitem = $DB->get_record('grade_items', ['courseid' => $COURSE->id, 'itemtype' => 'course'],
            'id,grademin,grademax');
        $coursegrade = $coursegradeitem && $reportuser ? $DB->get_record('grade_grades',
            ['itemid' => $coursegradeitem->id, 'userid' => $reportuser->id], 'finalgrade') : false;
        $percentage = $coursegrade && $coursegrade->finalgrade !== null &&
            $coursegradeitem->grademax > $coursegradeitem->grademin ?
            100 * ($coursegrade->finalgrade - $coursegradeitem->grademin) /
                ($coursegradeitem->grademax - $coursegradeitem->grademin) : null;
        $progress = \core_completion\progress::get_course_progress_percentage($COURSE, $reportuserid);
        $gradehero = [
            'title' => format_string($COURSE->fullname),
            'description' => shorten_text(trim(strip_tags(format_text($COURSE->summary, $COURSE->summaryformat))), 160),
            'name' => format_string($COURSE->fullname),
            'summary' => shorten_text(trim(strip_tags(format_text($COURSE->summary, $COURSE->summaryformat))), 160),
            'courseurl' => (new moodle_url('/course/view.php', ['id' => $COURSE->id]))->out(false),
            'username' => $reportuser ? fullname($reportuser) : '',
            'initials' => $reportuser ? core_text::strtoupper(core_text::substr($reportuser->firstname, 0, 1) .
                core_text::substr($reportuser->lastname, 0, 1)) : '',
            'email' => $reportuser ? $reportuser->email : '',
            'hasgrade' => $percentage !== null,
            'grade' => $percentage !== null ? format_float($percentage, 1) . '%' : '—',
            'progress' => $progress !== null ? round($progress) . '%' : '—',
        ];
    }
}

if ($ismydashboard && isloggedin() && !isguestuser()) {
    $courses = enrol_get_users_courses($USER->id, true, 'id, fullname, shortname, summary, summaryformat, category');

    // Site administrators are commonly not enrolled. Showing the catalogue as a
    // fallback keeps the dashboard useful without fabricating enrolments.
    if (empty($courses) && is_siteadmin()) {
        $courses = get_courses('all', 'c.sortorder ASC',
            'c.id, c.fullname, c.shortname, c.summary, c.summaryformat, c.category, c.visible');
        unset($courses[SITEID]);
    }

    $progresssum = 0;
    $categoryids = [];
    foreach (array_values($courses) as $index => $course) {
        $progress = \core_completion\progress::get_course_progress_percentage($course, $USER->id);
        $progress = $progress === null ? 0 : (int)round($progress);
        $progresssum += $progress;
        $categoryids[(int)$course->category] = true;

        $card = [
            'name' => format_string($course->fullname),
            'url' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            'imageurl' => $getcourseimageurl($course),
            'summary' => shorten_text(trim(strip_tags(format_text($course->summary, $course->summaryformat))), 115),
            'progress' => $progress,
            'progressstyle' => 'width: ' . $progress . '%',
            'category' => format_string($DB->get_field('course_categories', 'name', ['id' => $course->category]) ?: ''),
            'action' => $progress >= 100 ? get_string('reviewcourse', 'theme_minerva') :
                ($progress > 0 ? get_string('continue') : get_string('courseactionstart', 'theme_minerva')),
            'inprogress' => $progress > 0 && $progress < 100,
        ];

        if ($index < 4) {
            $dashboardcourses[] = $card;
        } else if (count($dashboardfeatured) < 4) {
            $dashboardfeatured[] = $card;
        }
    }

    $dashboardfeatured = array_slice(array_merge($dashboardfeatured, $dashboardcourses), 0, 4);

    $coursecount = count($courses);
    $averageprogress = $coursecount ? (int)round($progresssum / $coursecount) : 0;
    $issuedbadges = $DB->count_records('badge_issued', ['userid' => $USER->id]);
    $dashboardstats = [
        ['iconurl' => $OUTPUT->image_url('stat-courses', 'theme_minerva')->out(false),
            'value' => $coursecount, 'label' => get_string('mycourses'),
            'url' => (new moodle_url('/my/courses.php'))->out(false)],
        ['iconurl' => $OUTPUT->image_url('stat-tracks', 'theme_minerva')->out(false),
            'value' => count($categoryids), 'label' => get_string('learningtracks', 'theme_minerva'),
            'url' => (new moodle_url('/course/index.php'))->out(false)],
        ['iconurl' => $OUTPUT->image_url('stat-certificates', 'theme_minerva')->out(false),
            'value' => $issuedbadges, 'label' => get_string('completedcourses', 'theme_minerva'),
            'url' => (new moodle_url('/badges/mybadges.php'))->out(false)],
        ['iconurl' => $OUTPUT->image_url('stat-progress', 'theme_minerva')->out(false),
            'value' => $averageprogress . '%', 'label' => get_string('averageprogress', 'theme_minerva'),
            'url' => (new moodle_url('/my/courses.php'))->out(false)],
    ];
}

if ($iscoursepage && isloggedin() && !isguestuser()) {
    $modinfo = get_fast_modinfo($COURSE);
    $sectionactivities = $modinfo->get_sections();
    $completion = new completion_info($COURSE);
    $forumtypes = $modinfo->get_instances_of('forum') ? $DB->get_records_menu('forum', ['course' => $COURSE->id], '', 'id, type') : [];
    $completionstates = $DB->get_records_sql_menu(
        'SELECT cmc.coursemoduleid, cmc.completionstate
           FROM {course_modules_completion} cmc
           JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid
          WHERE cm.course = :courseid AND cmc.userid = :userid',
        ['courseid' => $COURSE->id, 'userid' => $USER->id]
    );
    $activitycount = 0;
    $trackedactivitycount = 0;
    $completedcount = 0;
    $continueurl = '';
    $firstactivityurl = '';
    $currentsectionid = $PAGE->url->get_path() === '/course/section.php' ?
        (int)$PAGE->url->get_param('id') : 0;
    foreach ($modinfo->get_section_info_all() as $sectionnumber => $sectioninfo) {
        if (!$sectioninfo->uservisible) {
            continue;
        }
        $sectionactivitycount = 0;
        foreach ($sectionactivities[$sectionnumber] ?? [] as $cmid) {
            $cm = $modinfo->get_cm($cmid);
            if (!$cm->uservisible) {
                continue;
            }
            $tracking = (int)$completion->is_enabled($cm);
            if (!$cm->deletioninprogress && ($tracking === COMPLETION_TRACKING_MANUAL ||
                    theme_minerva_activity_accepts_response($cm, $forumtypes[$cm->instance] ?? null))) {
                $sectionactivitycount++;
                $activitycount++;
                if (!$firstactivityurl && $cm->url) {
                    $firstactivityurl = $cm->url->out(false);
                }

                // Only tracked activities contribute to a completion percentage Moodle can confirm.
                if ($tracking !== COMPLETION_TRACKING_NONE) {
                    $trackedactivitycount++;
                    if (!empty($completionstates[$cmid])) {
                        $completedcount++;
                    } else if (!$continueurl && $cm->url) {
                        $continueurl = $cm->url->out(false);
                    }
                }
            }
            if ($sectionnumber === 0) {
                continue;
            }
            if ($cm->url && count($coursematerials) < 5 &&
                    in_array($cm->modname, ['resource', 'page', 'url', 'book', 'folder'], true)) {
                $coursematerials[] = [
                    'name' => format_string($cm->name),
                    'url' => $cm->url->out(false),
                    'type' => get_string('modulename', $cm->modname),
                ];
            }
            if (!$coursehelp && $cm->url && $cm->modname === 'forum') {
                $coursehelp = [
                    'url' => $cm->url->out(false),
                    'action' => get_string('courseopenforum', 'theme_minerva'),
                ];
            }
        }
        if ($sectionnumber === 0) {
            continue;
        }
        $isactivesection = $currentsectionid > 0 && $currentsectionid === (int)$sectioninfo->id;
        $sectionname = format_string(get_section_name($COURSE, $sectioninfo));
        if ($isactivesection && $iscoursesection) {
            $activecoursemodulename = $sectionname;
        }
        $coursemodules[] = [
            'number' => $sectionnumber,
            'name' => $sectionname,
            'url' => (new moodle_url('/course/section.php', ['id' => $sectioninfo->id]))->out(false),
            'activitycount' => $sectionactivitycount,
            'activitylabel' => $sectionactivitycount === 1 ? get_string('courseactivityone', 'theme_minerva') :
                get_string('courseactivities', 'theme_minerva'),
            'active' => $isactivesection,
        ];
    }
    if (!$coursehelp) {
        $coursehelp = [
            'url' => (new moodle_url('/user/contactsitesupport.php'))->out(false),
            'action' => get_string('coursecontactsupport', 'theme_minerva'),
        ];
    }
    $courseprogress = $trackedactivitycount ? (int)floor(100 * $completedcount / $trackedactivitycount) : 0;
    $coursehero = [
        'title' => format_string($COURSE->fullname),
        'description' => shorten_text(trim(strip_tags(format_text($COURSE->summary, $COURSE->summaryformat))), 190),
        'name' => format_string($COURSE->fullname),
        'category' => format_string($DB->get_field('course_categories', 'name', ['id' => $COURSE->category]) ?: ''),
        'summary' => shorten_text(trim(strip_tags(format_text($COURSE->summary, $COURSE->summaryformat))), 190),
        'imageurl' => $getcourseimageurl($COURSE),
        'progress' => $courseprogress,
        'progressstyle' => 'width: ' . $courseprogress . '%',
        'activities' => $activitycount,
        'completedactivities' => $completedcount,
        'progressdetail' => get_string('coursecompletedof', 'theme_minerva',
            (object)['completed' => $completedcount, 'total' => $trackedactivitycount]),
        'modules' => count($coursemodules),
        'continueurl' => $continueurl ?: $firstactivityurl ?: ($coursematerials[0]['url'] ??
            (new moodle_url('/course/view.php', ['id' => $COURSE->id]))->out(false)),
        'continueaction' => $courseprogress >= 100 ? get_string('reviewcourse', 'theme_minerva') :
            get_string('continuelearning', 'theme_minerva'),
    ];
}

// Extend the shared banner to Moodle's native account, communication, learning,
// reporting and management pages. These pages keep their own forms and actions.
$expandedarea = theme_minerva_get_page_area($pagepath, $PAGE->pagelayout);
$expandedintro = $expandedarea ? get_string(
    $pagepath === '/tag/search.php' ? 'tagsearchintro' : 'area' . $expandedarea . 'intro', 'theme_minerva') : '';
$expandedtitle = format_string($PAGE->title);
if ($expandedarea) {
    // Moodle appends the site name to many browser titles. Keep the subject,
    // but omit this repeated technical suffix in the visual banner.
    $sitenamepattern = preg_quote(format_string($SITE->fullname), '/');
    $expandedtitle = trim(preg_replace('/\s*\|\s*' . $sitenamepattern . '\s*$/u', '', $expandedtitle));
    $expandedtitle = trim(preg_replace('/^' . $sitenamepattern . ':\s*/u', '', $expandedtitle));
    if ($pagepath === '/calendar/view.php') {
        $expandedtitle = get_string('calendartitle', 'theme_minerva');
    }
    if ($pagepath === '/user/contactsitesupport.php') {
        $expandedtitle = get_string('supporttitle', 'theme_minerva');
    }
    if ($pagepath === '/theme/minerva/validate.php') {
        $expandedtitle = get_string('validationtitle', 'theme_minerva');
    }
    if ($expandedarea === 'grades' && !empty($COURSE->id) && (int)$COURSE->id !== SITEID) {
        $expandedtitle = format_string($COURSE->fullname);
    }
    if (strpos($pagepath, '/mod/') === 0) {
        // Activity page titles often start with a technical course shortname.
        // The shared banner should name the activity, as the course context is
        // already available in the breadcrumbs and navigation.
        if (!empty($PAGE->cm)) {
            $expandedtitle = format_string($PAGE->cm->name);
        } else if (!empty($COURSE->shortname)) {
            $shortnamepattern = preg_quote(format_string($COURSE->shortname), '/');
            $expandedtitle = trim(preg_replace('/^' . $shortnamepattern . ':\s*/u', '', $expandedtitle));
        }
    }
    if ($pagepath === '/user/profile.php' &&
            (!(int)$PAGE->url->get_param('id') || (int)$PAGE->url->get_param('id') === (int)$USER->id)) {
        $expandedtitle = get_string('myprofiletitle', 'theme_minerva');
    }
}
$ismunicipalpage = in_array($pagepath, [
    '/user/index.php', '/course/overview.php', '/my/courses.php',
    '/badges/mybadges.php', '/badges/index.php', '/badges/badge.php',
], true) || $expandedarea || strpos($pagepath, '/mod/quiz/') === 0 || $PAGE->pagelayout === 'frontpage';
$canrenderhero = (isloggedin() && !isguestuser()) || in_array($pagepath,
    ['/course/search.php', '/theme/minerva/validate.php'], true);
if ($ismunicipalpage && !$iscoursepage && !$iscoursecategory && !$gradehero && $canrenderhero) {
    $hascourse = !empty($COURSE->id) && (int)$COURSE->id !== SITEID;
    $isbadgespage = strpos($pagepath, '/badges/') === 0;
    $municipalhero = [
        'title' => $isbadgespage ? get_string('completedcourses', 'theme_minerva') :
            ($PAGE->pagelayout === 'frontpage' ? $dashboardhero['title'] :
                ($expandedarea ? $expandedtitle :
                    ($hascourse ? format_string($COURSE->fullname) : format_string($PAGE->title)))),
        'description' => $isbadgespage ? get_string('badgesintro', 'theme_minerva') :
            ($expandedarea ? $expandedintro : ($hascourse ?
            shorten_text(trim(strip_tags(format_text($COURSE->summary, $COURSE->summaryformat))), 190) :
            $dashboardhero['description'])),
        'compact' => $expandedarea || strpos($pagepath, '/mod/quiz/') === 0,
    ];
}
if ($municipalhero && $expandedarea) {
    $extraclasses[] = 'minerva-native-page';
    $extraclasses[] = 'minerva-area-' . $expandedarea;
    $bodyattributes = $OUTPUT->body_attributes($extraclasses);
}
if ($municipalhero) {
    if ($pagepath === '/user/index.php') {
        // The participants renderer combines this heading with its native action bar.
        $pagesection = false;
    } else if (strpos($pagepath, '/badges/') === 0 && $pagepath !== '/badges/mybadges.php') {
        $pagesection = [
            'title' => get_string('completedcourses', 'theme_minerva'),
            'description' => get_string('badgesintro', 'theme_minerva'),
        ];
    }
}

$certificateoverview = false;
if ($pagepath === '/badges/mybadges.php' && isloggedin() && !isguestuser()) {
    $issuedcount = $DB->count_records('badge_issued', ['userid' => $USER->id]);
    $completedcount = $DB->count_records_select('course_completions',
        'userid = :userid AND timecompleted > 0', ['userid' => $USER->id]);
    $enrolledcount = count(enrol_get_my_courses('id'));
    $badgerecords = $DB->get_records_sql(
        'SELECT bi.id, bi.uniquehash, bi.dateissued, b.name
           FROM {badge_issued} bi
           JOIN {badge} b ON b.id = bi.badgeid
          WHERE bi.userid = :userid
       ORDER BY bi.dateissued DESC, bi.id DESC',
        ['userid' => $USER->id], 0, 20);
    $badgerows = [];
    foreach ($badgerecords as $badge) {
        $badgerows[] = [
            'name' => format_string($badge->name),
            'date' => userdate($badge->dateissued, get_string('strftimedatefullshort', 'langconfig')),
            'code' => $badge->uniquehash,
            'validationurl' => (new moodle_url('/theme/minerva/validate.php',
                ['code' => $badge->uniquehash]))->out(false),
        ];
    }
    $pendingbadges = [];
    foreach (enrol_get_users_courses($USER->id, true, 'id,fullname,shortname') as $enrolledcourse) {
        foreach ($DB->get_records('badge', ['courseid' => $enrolledcourse->id], 'id',
                'id,name,status') as $candidate) {
            if (strpos($candidate->name, 'Certificação Minerva — ') !== 0 ||
                    !in_array((int)$candidate->status, [1, 3], true) ||
                    $DB->record_exists('badge_issued', ['badgeid' => $candidate->id, 'userid' => $USER->id])) {
                continue;
            }
            $progress = \core_completion\progress::get_course_progress_percentage($enrolledcourse, $USER->id);
            $progress = is_numeric($progress) ? max(0, min(100, round($progress))) : 0;
            $actionurl = (new moodle_url('/course/view.php', ['id' => $enrolledcourse->id]))->out(false);
            $criterion = $DB->get_record('course_completion_criteria',
                ['course' => $enrolledcourse->id, 'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY],
                'id,moduleinstance');
            if ($criterion) {
                $targetcm = get_fast_modinfo($enrolledcourse, $USER->id)->get_cm($criterion->moduleinstance);
                if ($targetcm->uservisible && $targetcm->url) {
                    $actionurl = $targetcm->url->out(false);
                }
            }
            $pendingbadges[] = [
                'name' => format_string($candidate->name),
                'course' => format_string($enrolledcourse->fullname),
                'progress' => $progress,
                'progressstyle' => 'width: ' . $progress . '%;',
                'status' => $progress >= 100 ? get_string('awaitingformalcompletion', 'theme_minerva') :
                    get_string('awaitingcoursecompletion', 'theme_minerva'),
                'url' => $actionurl,
            ];
        }
    }
    $pdfenabled = \core_plugin_manager::instance()->get_plugin_info('mod_customcert');
    $pdfrows = [];
    if ($pdfenabled && $pdfenabled->is_enabled()) {
        foreach (enrol_get_users_courses($USER->id, true, 'id,fullname,shortname') as $pdfcourse) {
            $modinfo = get_fast_modinfo($pdfcourse, $USER->id);
            foreach ($modinfo->get_instances_of('customcert') as $pdfcm) {
                if (!$pdfcm->uservisible || !has_capability('mod/customcert:receiveissue', $pdfcm->context)) {
                    continue;
                }
                $issue = $DB->get_record('customcert_issues', ['customcertid' => $pdfcm->instance,
                    'userid' => $USER->id]);
                $pdfrows[] = [
                    'name' => format_string($pdfcm->name, true, ['context' => $pdfcm->context]),
                    'course' => format_string($pdfcourse->fullname),
                    'url' => $pdfcm->url->out(false),
                    'issued' => (bool)$issue,
                    'date' => $issue ? userdate($issue->timecreated,
                        get_string('strftimedatefullshort', 'langconfig')) : '',
                    'code' => $issue ? $issue->code : '',
                    'validationurl' => $issue ? (new moodle_url('/mod/customcert/verify_certificate.php',
                        ['contextid' => $pdfcm->context->id, 'code' => $issue->code]))->out(false) : '',
                ];
            }
        }
    }
    $certificateoverview = [
        'pdfenabled' => $pdfenabled && $pdfenabled->is_enabled(),
        'haspdfcertificates' => !empty($pdfrows),
        'pdfcertificates' => $pdfrows,
        'issuedcount' => $issuedcount,
        'completedcount' => $completedcount,
        'enrolledcount' => $enrolledcount,
        'hasbadges' => !empty($badgerows),
        'badges' => $badgerows,
        'pendingcount' => count($pendingbadges),
        'haspendingbadges' => !empty($pendingbadges),
        'pendingbadges' => $pendingbadges,
    ];
}

// The sidebar has destinations that are not part of Moodle's primary menu.
// Do not inherit a broad primary selection (for example Site administration
// on the course catalogue) when one of those destinations is open.
$sidebaractive = [
    'sidebarcatalogactive' => $iscatalogpage || $pagepath === '/course/search.php',
    'sidebarbadgesactive' => strpos($pagepath, '/badges/') === 0,
    'sidebarcalendaractive' => strpos($pagepath, '/calendar/') === 0,
    'sidebarsupportactive' => $pagepath === '/user/contactsitesupport.php',
    'sidebarvalidationactive' => $pagepath === '/theme/minerva/validate.php',
];
$sidebarprimarymenu = $primarymenu['moremenu'];
foreach ($sidebarprimarymenu['nodearray'] ?? [] as $index => $node) {
    $node = (array)$node;
    if (in_array(true, $sidebaractive, true)) {
        $node['isactive'] = false;
    } else if (($node['key'] ?? '') === 'siteadminnode') {
        $node['isactive'] = strpos($pagepath, '/admin/') === 0;
    } else if (($node['key'] ?? '') === 'myhome') {
        $node['isactive'] = in_array($pagepath, ['/my/', '/my/index.php'], true);
    } else if (($node['key'] ?? '') === 'home') {
        $node['isactive'] = in_array($pagepath, ['/', '/index.php'], true);
    }
    $sidebarprimarymenu['nodearray'][$index] = $node;
}

$initialheader = false;
$adminsearchform = false;
if ($pagepath === '/admin/search.php' && $secondarynavigation) {
    $fragment = new \theme_minerva\output\html_fragment($OUTPUT->full_header());
    $form = $fragment->first('.//form[.//input[@name="query" and not(@type="hidden")]]');
    $header = $fragment->first('.//header[@id="page-header"]');
    if ($form && $header) {
        $adminsearchform = $fragment->html($form);
        $form->parentNode->removeChild($form);
        $header->setAttribute('class', $header->getAttribute('class') . ' minerva-admin-search-relocated');
        $initialheader = $fragment->contents();
    }
}

$templatecontext = [
    'catalogtoolbar' => $pagepath === '/course/index.php' ?
        theme_minerva_core_course_renderer::catalogue_toolbar($PAGE) : '',
    'initialheader' => $initialheader,
    'adminsearchform' => $adminsearchform,
    'sitename' => format_string($SITE->shortname, true, [
        'context' => context_course::instance(SITEID),
        'escape' => false,
    ]),
    'output' => $OUTPUT,
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'bodyattributes' => $bodyattributes,
    'courseindexopen' => $courseindexopen,
    'blockdraweropen' => $blockdraweropen,
    'courseindex' => $courseindex,
    'primarymoremenu' => $sidebarprimarymenu,
    'secondarymoremenu' => $secondarynavigation ?: false,
    'coursesectiontabs' => $coursesectiontabs,
    'hascoursesectiontabs' => !empty($coursesectiontabs),
    'activecoursemodulename' => $activecoursemodulename,
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'forceblockdraweropen' => $forceblockdraweropen,
    'regionmainsettingsmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'overflow' => $overflow,
    'headercontent' => $headercontent,
    'addblockbutton' => $addblockbutton,
    'ismydashboard' => $ismydashboard,
    'iscoursecategory' => $iscoursecategory,
    'iscatalogpage' => $iscatalogpage,
    'iscoursecategoryroot' => $iscoursecategoryroot && !empty($catalogcourses),
    'catalogcourses' => $catalogcourses,
    'catalogcategories' => $catalogcategories,
    'isusergradereport' => $isusergradereport,
    'gradehero' => $gradehero,
    'municipalhero' => $municipalhero,
    'pagesection' => $pagesection,
    'certificateoverview' => $certificateoverview,
    'cataloghero' => $cataloghero,
    'dashboardhero' => $dashboardhero,
    'dashboardname' => fullname($USER),
    'dashboardcourses' => $dashboardcourses,
    'dashboardfeatured' => $dashboardfeatured,
    'dashboardstats' => $dashboardstats,
    'iscoursepage' => $iscoursepage,
    'courseheaderactions' => array_values($courseheaderactions),
    'hascourseheaderactions' => !empty($courseheaderactions),
    'isnotificationpage' => $pagepath === '/message/output/popup/notifications.php',
    'coursehero' => $coursehero,
    'coursemodules' => $coursemodules,
    'coursematerials' => $coursematerials,
    'hascoursematerials' => !empty($coursematerials),
    'coursehelp' => $coursehelp,
    'courseedittip' => !empty($coursehero) && $PAGE->user_allowed_editing() &&
        has_capability('moodle/course:manageactivities', $PAGE->context),
    'coursebulkaction' => $coursebulkaction,
    'hascoursemodules' => !empty($coursemodules),
];
$templatecontext += $sidebaractive;

echo $OUTPUT->render_from_template('theme_minerva/drawers', $templatecontext);
