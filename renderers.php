<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/badges/renderer.php');
require_once($CFG->dirroot . '/course/renderer.php');

/** Render the catalogue's native toolbar beside its tabs from the first paint. */
class theme_minerva_core_course_renderer extends core_course_renderer {
    private static ?WeakMap $cataloguetoolbars = null;

    public function render_from_template($templatename, $context) {
        $html = parent::render_from_template($templatename, $context);
        if ($templatename === 'core_course/category_actionbar' &&
                $this->page->url->get_path() === '/course/index.php') {
            self::$cataloguetoolbars ??= new WeakMap();
            self::$cataloguetoolbars[$this->page] = $html;
            return '';
        }
        return $html;
    }

    public static function catalogue_toolbar(moodle_page $page): string {
        return self::$cataloguetoolbars[$page] ?? '';
    }
}

/** Identify already-authorised profile fields for the compact profile header. */
class theme_minerva_core_user_myprofile_renderer extends \core_user\output\myprofile\renderer {
    private static ?WeakMap $contactinheader = null;

    /** Use the same tree builder and visibility rules as the native profile. */
    public function prepare_header_contact(stdClass $user, bool $currentuser, ?stdClass $course = null): array {
        $tree = \core_user\output\myprofile\manager::build_tree($user, $currentuser, $course);
        $contact = $tree->categories['contact'] ?? null;
        $data = ['profilemetadata' => '', 'profileextra' => '', 'profileedit' => ''];
        if ($contact) {
            $nodes = $contact->nodes;
            foreach (['email', 'timezone'] as $field) {
                if (isset($nodes[$field])) {
                    $data['profilemetadata'] .= $this->render_node($nodes[$field]);
                }
            }
            foreach ($nodes as $node) {
                if ($node->name === 'editprofile' && $node->url) {
                    $data['profileedit'] = html_writer::link($node->url, $node->title,
                        ['class' => 'btn btn-outline-primary minerva-profile-edit']);
                } else if (!$course && !in_array($node->name, ['email', 'timezone'], true)) {
                    $data['profileextra'] .= $this->render_node($node);
                }
            }
        }
        self::$contactinheader ??= new WeakMap();
        self::$contactinheader[$this->page] = $course ? ['email', 'timezone', 'editprofile'] : true;
        return $data;
    }

    public function render_node(\core_user\output\myprofile\node $node) {
        $html = parent::render_node($node);
        return preg_replace('/^<li\b/', '<li data-minerva-profile-node="' . s($node->name) . '"', $html, 1);
    }

    public function render_category(\core_user\output\myprofile\category $category) {
        if (isset(self::$contactinheader[$this->page]) && $category->name === 'contact') {
            $relocated = self::$contactinheader[$this->page];
            if ($relocated === true) {
                return '';
            }
            $fragment = new \theme_minerva\output\html_fragment(parent::render_category($category));
            foreach ($relocated as $field) {
                $node = $fragment->first('.//li[@data-minerva-profile-node="' . $field . '"]');
                if ($node) {
                    $node->parentNode->removeChild($node);
                }
            }
            return $fragment->first('.//li') ? $fragment->contents() : '';
        }
        $html = parent::render_category($category);
        return preg_replace('/^<section\b/', '<section data-minerva-profile-category="' . s($category->name) . '"', $html, 1);
    }
}

/** Presents the native badge overview in accessible, grouped cards. */
class theme_minerva_core_badges_renderer extends core_badges_renderer {
    public function print_badge_overview($badge, $context) {
        // Keep native permission checks, actions and metadata supplied by Moodle.
        $html = parent::print_badge_overview($badge, $context);
        $document = new DOMDocument('1.0', 'UTF-8');
        $previouserrors = libxml_use_internal_errors(true);
        try {
            $loaded = $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previouserrors);
        }
        $root = $loaded ? $document->getElementById('badge-overview') : null;
        if (!$root) {
            return $html;
        }
        $root->setAttribute('class', 'minerva-badge-overview');
        $children = iterator_to_array($root->childNodes);
        $section = null;
        $index = 0;
        foreach ($children as $child) {
            if ($child instanceof DOMElement && strtolower($child->tagName) === 'h3') {
                $section = $document->createElement('section');
                $section->setAttribute('class', 'minerva-badge-section');
                $child->setAttribute('id', 'minerva-badge-section-' . ++$index);
                $section->setAttribute('aria-labelledby', $child->getAttribute('id'));
                if ($index === 1) {
                    $section->setAttribute('class', 'minerva-badge-section minerva-badge-details');
                } else if (trim($child->textContent) === get_string('bcriteria', 'badges')) {
                    $section->setAttribute('class', 'minerva-badge-section minerva-badge-criteria');
                }
                $root->appendChild($section);
            }
            if ($section) {
                $section->appendChild($child);
            }
        }
        // Pull the existing image and its caption out of the metadata list.
        $details = $root->firstElementChild;
        $list = $details ? $details->getElementsByTagName('dl')->item(0) : null;
        if ($list) {
            $figure = $document->createElement('figure');
            $figure->setAttribute('class', 'minerva-badge-artwork');
            foreach (iterator_to_array($list->getElementsByTagName('dt')) as $label) {
                $value = $label->nextElementSibling;
                if (!$value || strtolower($value->tagName) !== 'dd') {
                    continue;
                }
                if (trim($label->textContent) === get_string('badgeimage', 'badges')) {
                    while ($value->firstChild) {
                        $figure->appendChild($value->firstChild);
                    }
                } else if (trim($label->textContent) === get_string('imagecaption', 'badges')) {
                    $caption = $document->createElement('figcaption');
                    while ($value->firstChild) {
                        $caption->appendChild($value->firstChild);
                    }
                    $figure->appendChild($caption);
                } else {
                    continue;
                }
                $list->removeChild($label);
                $list->removeChild($value);
            }
            if ($figure->getElementsByTagName('img')->length) {
                $details->appendChild($figure);
            }
        }
        return $document->saveHTML($root);
    }
}
