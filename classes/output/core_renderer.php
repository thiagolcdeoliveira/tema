<?php
// This file is part of Moodle - http://moodle.org/.

namespace theme_minerva\output;

defined('MOODLE_INTERNAL') || die();

/** Deliver Minerva's final layout with the initial HTML. */
class core_renderer extends \theme_boost\output\core_renderer {
    /** Activity management outputs image URLs directly, rather than pix_icon markup. */
    public function standard_head_html() {
        $html = parent::standard_head_html();
        if ($this->page->url->get_path() === '/user/profile.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/profile_actions.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/profile_actions.css'),
                ]))->out(false),
            ]);
        }
        $html .= \html_writer::empty_tag('link', [
            'rel' => 'stylesheet',
            'href' => (new \moodle_url('/theme/minerva/styles/index_toggle.css', [
                'v' => filemtime(__DIR__ . '/../../styles/index_toggle.css'),
            ]))->out(false),
        ]);
        if ($this->page->url->get_path() === '/mod/customcert/verify_certificate.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/certificate_verify.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/certificate_verify.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/mod/customcert/manage_templates.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/certificate_templates.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/certificate_templates.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/mod/customcert/edit.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/certificate_editor.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/certificate_editor.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'mod-customcert-mod') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/certificate_settings.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/certificate_settings.css'),
                ]))->out(false),
            ]);
        }
        $html .= \html_writer::empty_tag('link', [
            'rel' => 'stylesheet',
            'href' => (new \moodle_url('/theme/minerva/styles/editor_appearance.css', [
                'v' => filemtime(__DIR__ . '/../../styles/editor_appearance.css'),
            ]))->out(false),
        ]);
        if ($this->page->pagetype === 'mod-assign-editsubmission') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/assignment_edit_submission.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/assignment_edit_submission.css'),
                ]))->out(false),
            ]);
        }
        if (str_starts_with($this->page->url->get_path(), '/grade/import/') ||
                str_starts_with($this->page->url->get_path(), '/grade/export/')) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_import.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_import.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/edit/letter/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_letters.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_letters.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/edit/scale/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_scales.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_scales.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/report/grader/preferences.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_preferences.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_preferences.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/edit/tree/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_setup.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_setup.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/report/user/index.php' ||
                ($this->page->url->get_path() === '/course/user.php' && $this->page->url->get_param('mode') === 'grade')) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_user_report.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_user_report.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/report/summary/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_summary.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_summary.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/report/singleview/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_singleview.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_singleview.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/report/overview/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_overview.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_overview.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/grade/report/history/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grade_history_selector.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grade_history_selector.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->pagetype, ['grade-report-grader-index', 'grade-report-singleview-index'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/grader_toolbar.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/grader_toolbar.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->url->get_path(), ['/group/index.php', '/group/groupings.php', '/group/overview.php'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/group_lists.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/group_lists.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/group/members.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/group_members.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/group_members.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->url->get_path(), ['/enrol/instances.php', '/enrol/otherusers.php'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/enrolment_methods.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/enrolment_methods.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/user/index.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/participants_layout.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/participants_layout.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->url->get_path(), ['/course/view.php', '/course/section.php'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/course_activity_interactions.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/course_activity_interactions.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->cm && $this->page->pagetype !== 'mod-assign-view') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/activity_header_icon.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/activity_header_icon.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->pagetype, ['mod-forum-view', 'mod-forum-subscribers'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/forum_surfaces.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/forum_surfaces.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'mod-assign-view') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/assignment_summary.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/assignment_summary.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/course/reset.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/reset_layout.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/reset_layout.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/backup/copy.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/copy_layout.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/copy_layout.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/backup/restorefile.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/restore_layout.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/restore_layout.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->url->get_path() === '/backup/import.php') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/import_layout.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/import_layout.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->url->get_path(), ['/backup/backup.php', '/backup/import.php'], true)) {
            foreach (['styles/backup_navigation.css' => 'link', 'javascript/backup_navigation.js' => 'script'] as $asset => $tag) {
                $url = (new \moodle_url('/theme/minerva/' . $asset, [
                    'v' => filemtime(__DIR__ . '/../../' . $asset),
                ]))->out(false);
                $html .= $tag === 'link' ? \html_writer::empty_tag('link', ['rel' => 'stylesheet', 'href' => $url]) :
                    \html_writer::tag('script', '', ['src' => $url, 'defer' => 'defer']);
            }
        }
        if (in_array($this->page->pagetype, ['report-log-index', 'admin-report-log-index'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/activity_logs.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/activity_logs.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'admin-roles-assign') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/permissions_assign.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/permissions_assign.css'),
                ]))->out(false),
            ]);
        }
        if (in_array($this->page->pagetype, ['admin-roles-permissions', 'admin-roles-check'], true)) {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/permissions_search.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/permissions_search.css'),
                ]))->out(false),
            ]);
            $html .= \html_writer::tag('script', '', [
                'src' => (new \moodle_url('/theme/minerva/javascript/permissions_search.js', [
                    'v' => filemtime(__DIR__ . '/../../javascript/permissions_search.js'),
                ]))->out(false),
                'defer' => 'defer',
            ]);
        }
        if ($this->page->pagetype === 'admin-roles-check') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/permissions_check.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/permissions_check.css'),
                ]))->out(false),
            ]);
        }
        $html .= \html_writer::empty_tag('link', [
            'rel' => 'stylesheet',
            'href' => (new \moodle_url('/theme/minerva/styles/control_focus.css', [
                'v' => filemtime(__DIR__ . '/../../styles/control_focus.css'),
            ]))->out(false),
        ]);
        if ($this->page->pagetype === 'admin-roles-permissions') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/permissions.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/permissions.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'mod-assign-overrides') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/assignment_overrides.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/assignment_overrides.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'mod-assign-overrideedit') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/assignment_override.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/assignment_override.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'mod-assign-grading') {
            $html .= \html_writer::empty_tag('link', [
                'rel' => 'stylesheet',
                'href' => (new \moodle_url('/theme/minerva/styles/assignment_submissions.css', [
                    'v' => filemtime(__DIR__ . '/../../styles/assignment_submissions.css'),
                ]))->out(false),
            ]);
        }
        if ($this->page->pagetype === 'mod-customcert-view') {
            // Remove only the lighter fill behind the introduction, keeping its outer card.
            $html .= \html_writer::tag('style',
                'body.minerva-app#page-mod-customcert-view #region-main .activity-details {' .
                'background:transparent!important;}');
        }
        if ($this->page->pagetype === 'mod-assign-grader') {
            $html .= \html_writer::tag('script',
                'try { document.documentElement.dataset.minervaTheme = localStorage.getItem("minerva-theme") === "dark" ? "dark" : "light"; }' .
                'catch (e) { document.documentElement.dataset.minervaTheme = "light"; }' .
                'document.documentElement.dataset.bsTheme = document.documentElement.dataset.minervaTheme;');
            $html .= \html_writer::tag('script', '', [
                'src' => (new \moodle_url('/theme/minerva/javascript/assignment_grader.js'))->out(false),
                'defer' => 'defer',
            ]);
        }
        if ($this->page->pagetype !== 'admin-modules') {
            return $html;
        }
        $selectors = [];
        $prefix = 'html[data-minerva-theme="dark"] body#page-admin-modules #region-main ';
        foreach (\core_component::get_plugin_list('mod') as $name => $directory) {
            $path = $this->page->theme->resolve_image_location('monologo', $name, null);
            if (!$path || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'svg' ||
                    !$this->is_dark_plugin_svg($path)) {
                continue;
            }
            $selectors[] = $prefix . 'img.icon[src*="/' . $name . '/"][src*="/monologo"]';
            $selectors[] = $prefix . 'img.icon[src*="component=' . $name . '&"][src*="image=monologo"]';
        }
        if ($selectors) {
            $html .= \html_writer::tag('style',
                implode(",\n", $selectors) . ' { filter: brightness(0) invert(1); opacity: .9; }');
        }
        return $html;
    }

    /** Identify dark monochrome plugin artwork without recolouring branded icons. */
    public function pix_icon($pix, $alt, $component = 'moodle', ?array $attributes = null) {
        if ($this->page->pagetype === 'admin-plugins' &&
                preg_match('/\bpluginicon\b/', $attributes['class'] ?? '')) {
            $path = $this->page->theme->resolve_image_location($pix, $component, null);
            if ($path && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'svg' &&
                    $this->is_dark_plugin_svg($path)) {
                $attributes['class'] .= ' minerva-monochrome-plugin-icon';
            }
        }
        return parent::pix_icon($pix, $alt, $component, $attributes);
    }

    /** Only mark SVGs whose explicit paint colours are all dark and neutral. */
    private function is_dark_plugin_svg(string $path): bool {
        static $cache = [];
        if (array_key_exists($path, $cache)) {
            return $cache[$path];
        }
        $svg = file_get_contents($path);
        preg_match_all('/(?:fill|stroke)\s*(?:=\s*["\']|:\s*)([^"\'\s;>}]+)/i', $svg, $matches);
        // Plain SVG shapes without paint declarations use black by default.
        if (!$matches[1] && preg_match('/<(?:path|rect|circle|ellipse|polygon|polyline)\b/i', $svg) &&
                !preg_match('/<(?:style|image|use|linearGradient|radialGradient)\b/i', $svg)) {
            return $cache[$path] = true;
        }
        $dark = false;
        foreach ($matches[1] as $paint) {
            $paint = strtolower($paint);
            if (in_array($paint, ['none', 'transparent'], true)) {
                continue;
            }
            if (in_array($paint, ['black', 'currentcolor'], true)) {
                $dark = true;
                continue;
            }
            if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/', $paint, $hex)) {
                return $cache[$path] = false;
            }
            $hex = $hex[1];
            if (strlen($hex) === 3) {
                $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
            }
            $rgb = [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
            if (max($rgb) > 80 || max($rgb) - min($rgb) > 20) {
                return $cache[$path] = false;
            }
            $dark = true;
        }
        return $cache[$path] = $dark;
    }

    /** Place appearance immediately after the native editing switch. */
    public function edit_switch() {
        $switch = parent::edit_switch();
        if (in_array($this->page->pagelayout, ['login', 'popup', 'embedded', 'secure'], true)) {
            return $switch;
        }
        return $switch . $this->render_from_template('theme_minerva/appearance_toggle', []);
    }

    /** Keep the participants title and native enrolment controls in one card. */
    public function render_participants_tertiary_nav(object $course, ?string $renderedbuttons = null) {
        $navigation = parent::render_participants_tertiary_nav($course, $renderedbuttons);
        if ($this->page->url->get_path() !== '/user/index.php') {
            return $navigation;
        }
        $heading = \html_writer::tag('h2', get_string('tabparticipants', 'theme_minerva')) .
            \html_writer::tag('p', get_string('participantintro', 'theme_minerva'));
        return \html_writer::tag('header', $navigation . \html_writer::div($heading, 'minerva-participants-title'),
            ['class' => 'minerva-page-section-heading minerva-participants-header']);
    }

    /** Omit redundant headers on pages with their own title and controls. */
    public function full_header() {
        if (in_array($this->page->pagetype, ['grade-report-grader-index', 'grade-report-singleview-index'], true)) {
            return '';
        }
        $path = $this->page->url->get_path();
        if (in_array($path, ['/theme/minerva/validate.php', '/tag/search.php'], true) ||
                ($path === '/admin/settings.php' && $this->page->url->get_param('section') === 'frontpagesettings')) {
            return '';
        }
        return parent::full_header();
    }

    /** Render login icons inside their labels; the layout owns the language menu. */
    public function render_login(\core_auth\output\login $form) {
        if ($this->page->pagelayout !== 'login') {
            return parent::render_login($form);
        }
        $data = $form->export_for_template($this);
        $data->languagemenu = false;
        $fragment = new html_fragment($this->render_from_template('core/loginform', $data));
        foreach (['login-form-username', 'login-form-password'] as $field) {
            $container = $fragment->first('.//div[contains(concat(" ", @class, " "), " ' . $field . ' ")]');
            if (!$container) {
                continue;
            }
            $label = $container->getElementsByTagName('label')->item(0);
            $icon = $fragment->xpath->query('.//span[contains(concat(" ", @class, " "), " login-input-icon ")]',
                $container)->item(0);
            if ($label && $icon) {
                $icon->setAttribute('aria-hidden', 'true');
                $label->insertBefore($icon, $label->firstChild);
            }
        }
        return $fragment->contents();
    }

    /** Keep native header data and permissions while rendering the profile directly. */
    public function render_from_template($templatename, $context) {
        if ($templatename === 'core/full_header' && $this->page->pagetype === 'mod-assign-view') {
            $data = (array)$context;
            $data['headeractions'] = array_values(array_filter($data['headeractions'] ?? [],
                static fn($action) => strpos($action, 'toggle-manual-completion') === false));
            return parent::render_from_template($templatename, $data);
        }
        if ($templatename === 'core_admin/setting_configmultiselect') {
            $setting = (array)$context;
            if (($setting['id'] ?? '') === 'id_s__gradepenalty_enabledmodules') {
                $setting['fieldname'] = $setting['name'];
                return parent::render_from_template('theme_minerva/supported_activities', $setting);
            }
        }
        if ($templatename !== 'core/full_header' || $this->page->pagetype !== 'user-profile' ||
                $this->page->context->contextlevel !== CONTEXT_USER) {
            return parent::render_from_template($templatename, $context);
        }
        $data = (array)$context;
        $user = \core_user::get_user($this->page->context->instanceid, '*', MUST_EXIST);
        $identity = $this->profile_identity_data($data['contextheader'], $user);
        if ($identity === null) {
            return parent::render_from_template($templatename, $context);
        }
        $actions = $identity['profileedit'] . $data['pageheadingbutton'];
        if ($actions !== '') {
            // Preserve the native forms and their confirmation attributes in the dropdown.
            $fragment = new html_fragment($actions);
            foreach ($fragment->xpath->query('./a | .//form/button', $fragment->root) as $action) {
                $action->setAttribute('class', 'dropdown-item');
            }
            $identity['profileactionsmenu'] = $fragment->contents();
            unset($identity['profileedit']);
        }
        return parent::render_from_template('theme_minerva/profile_header', $data + $identity);
    }

    /** Style only the explicit participant identity, preserving the course header. */
    public function context_header($headerinfo = null, $headinglevel = 1): string {
        $html = parent::context_header($headerinfo, $headinglevel);
        if ($this->page->url->get_path() !== '/user/view.php' || empty($headerinfo['user']) ||
                !empty($headerinfo['user']->deleted)) {
            return $html;
        }
        $data = $this->profile_identity_data($html, $headerinfo['user'], $this->page->course);
        return $data === null ? $html : parent::render_from_template('theme_minerva/course_profile_identity', $data);
    }

    /** Reuse native identity markup and the permission-filtered profile tree. */
    private function profile_identity_data(string $html, \stdClass $user, ?\stdClass $course = null): ?array {
        global $USER;
        $fragment = new html_fragment($html);
        $avatar = $fragment->first('.//div[contains(concat(" ", @class, " "), " page-header-image ")]');
        $headings = $fragment->first('.//div[contains(concat(" ", @class, " "), " page-header-headings ")]');
        $buttons = $fragment->first('.//div[contains(concat(" ", @class, " "), " header-button-group ")]');
        if (!$headings) {
            return null;
        }
        foreach ($fragment->xpath->query('.//a[contains(@href, "/message/")]', $fragment->root) as $link) {
            foreach ($link->getElementsByTagName('span') as $title) {
                if (str_contains(' ' . $title->getAttribute('class') . ' ', ' header-button-title ')) {
                    $link->setAttribute('aria-label', trim($title->textContent));
                    $link->setAttribute('title', trim($title->textContent));
                    $title->setAttribute('class', $title->getAttribute('class') . ' visually-hidden');
                }
            }
        }
        $profile = $this->page->get_renderer('core_user', 'myprofile');
        $data = $profile->prepare_header_contact($user, $user->id == $USER->id, $course);
        $data['profileavatar'] = $fragment->html($avatar);
        $data['profileheadings'] = $fragment->html($headings);
        $data['profilebuttons'] = $fragment->html($buttons);
        return $data;
    }

    /** Split the average label before Moodle's sticky-column JavaScript starts. */
    public function container($contents, $classes = null, $id = null, $attributes = []) {
        if ($classes === 'gradeparent' && $this->page->pagetype === 'grade-report-grader-index') {
            $fragment = new html_fragment($contents);
            // The top-left heading must follow the same sticky column as the names.
            // Splitting its colspan keeps the email columns free to scroll normally.
            $corners = $fragment->xpath->query('.//th[contains(concat(" ", @class, " "), " topleft ")]',
                $fragment->root);
            foreach ($corners as $corner) {
                $span = max(1, (int)$corner->getAttribute('colspan'));
                if ($span > 1) {
                    $spacer = $fragment->document->createElement('th');
                    $spacer->setAttribute('colspan', (string)($span - 1));
                    $spacer->setAttribute('class', 'cell minerva-grade-identity-spacer');
                    $spacer->setAttribute('aria-hidden', 'true');
                    $corner->parentNode->insertBefore($spacer, $corner->nextSibling);
                }
                $corner->setAttribute('colspan', '1');
                $corner->setAttribute('class', 'cell header minerva-grade-identity-heading');
                $corner->setAttribute('scope', 'col');
                while ($corner->firstChild) {
                    $corner->removeChild($corner->firstChild);
                }
                $corner->appendChild($fragment->document->createTextNode(get_string('participants')));
            }
            $headers = $fragment->xpath->query('.//tr[contains(concat(" ", @class, " "), " avg ") or ' .
                'contains(concat(" ", @class, " "), " groupavg ")]/th[contains(concat(" ", @class, " "), " header ")]',
                $fragment->root);
            foreach ($headers as $header) {
                $span = (int)$header->getAttribute('colspan');
                if ($span > 1) {
                    $spacer = $fragment->document->createElement('td');
                    $spacer->setAttribute('colspan', (string)($span - 1));
                    $spacer->setAttribute('class', 'cell minerva-grade-average-spacer');
                    $spacer->setAttribute('aria-hidden', 'true');
                    $header->setAttribute('colspan', '1');
                    $header->parentNode->insertBefore($spacer, $header->nextSibling);
                }
            }
            $contents = $fragment->contents();
        }
        return parent::container($contents, $classes, $id, $attributes);
    }
}
