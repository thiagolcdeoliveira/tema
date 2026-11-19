<?php
// This file is part of Moodle - http://moodle.org/.

namespace theme_minerva\output;

defined('MOODLE_INTERNAL') || die();

/** Deliver Minerva's final layout with the initial HTML. */
class core_renderer extends \theme_boost\output\core_renderer {
    /** Omit redundant headers on pages with their own title and controls. */
    public function full_header() {
        $path = $this->page->url->get_path();
        if ($path === '/theme/minerva/validate.php' ||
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
