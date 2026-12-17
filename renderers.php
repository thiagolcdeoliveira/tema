<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/badges/renderer.php');
require_once($CFG->dirroot . '/course/renderer.php');
require_once($CFG->dirroot . '/webservice/renderer.php');
require_once($CFG->dirroot . '/admin/tool/task/renderer.php');
require_once($CFG->dirroot . '/grade/renderer.php');
require_once($CFG->dirroot . '/tag/classes/renderer.php');
require_once($CFG->dirroot . '/mod/workshop/renderer.php');

/** Group Workshop report labels with their corresponding sort controls. */
class theme_minerva_mod_workshop_renderer extends mod_workshop_renderer {
    protected function helper_sortable_heading($text, $sortid = null, $sortby = null, $sorthow = null) {
        return html_writer::span(parent::helper_sortable_heading($text, $sortid, $sortby, $sorthow),
            'minerva-workshop-sort');
    }

    protected function helper_grading_report_participant(stdclass $participant, array $userinfo) {
        return html_writer::div(parent::helper_grading_report_participant($participant, $userinfo),
            'minerva-workshop-participant');
    }
}

/** Place the native tag search and its actions on one content surface. */
class theme_minerva_core_tag_renderer extends core_tag_renderer {
    public function tag_search_page($query = '', $tagcollid = 0) {
        $tagcloud = core_tag_collection::get_tag_cloud($tagcollid, false, 150, 'name', $query);
        $hasresults = $tagcloud->get_count() > 0;
        $actions = $this->page->button;
        $this->page->set_button('');

        return $this->output->render_from_template('theme_minerva/tag_search', [
            'actions' => $actions,
            'searchform' => $this->search_form($query, $tagcollid),
            'tagcloud' => $hasresults ? $tagcloud->export_for_template($this->output) : null,
            'filtering' => $query !== '',
            'emptytext' => $hasresults ? '' : ($query !== '' ? get_string('notagsfound', 'tag', $query) :
                get_string('tagsearchempty', 'theme_minerva')),
        ]);
    }
}

/** Keep grade editing beside the report filters, in the initial HTML. */
class theme_minerva_core_grades_renderer extends core_grades_renderer {
    public function render_action_bar(\core_grades\output\action_bar $actionbar): string {
        $html = parent::render_action_bar($actionbar);
        if (!in_array($this->page->pagetype, ['grade-report-grader-index', 'grade-report-singleview-index'], true) ||
                !$this->page->button) {
            return $html;
        }
        $fragment = new \theme_minerva\output\html_fragment($html);
        $row = $fragment->first('.//div[contains(concat(" ", @class, " "), " d-flex ")]');
        if ($row) {
            $button = new \theme_minerva\output\html_fragment($this->page->button);
            $slot = $fragment->document->createElement('div');
            $slot->setAttribute('class', 'navitem minerva-grader-edit');
            foreach ($button->root->childNodes as $node) {
                $slot->appendChild($fragment->document->importNode($node, true));
            }
            $row->appendChild($slot);
        }
        return $fragment->contents();
    }
}

/** Keep the scheduled-task title outside the rounded scrolling table. */
class theme_minerva_tool_task_renderer extends tool_task_renderer {
    public function scheduled_tasks_table($tasks, $lastchanged = '') {
        $fragment = new \theme_minerva\output\html_fragment(parent::scheduled_tasks_table($tasks, $lastchanged));
        $caption = $fragment->first('.//table/caption');
        if ($caption) {
            $table = $caption->parentNode;
            $heading = $fragment->document->createElement('h2');
            $heading->setAttribute('id', 'minerva-scheduled-tasks-title');
            $heading->setAttribute('class', 'minerva-scheduled-tasks-title');
            $heading->appendChild($fragment->document->createTextNode($caption->textContent));
            $surface = $table;
            if ($table->parentNode instanceof DOMElement && preg_match('/\b(no-overflow|table-responsive)\b/',
                    $table->parentNode->getAttribute('class'))) {
                $surface = $table->parentNode;
            }
            $surface->parentNode->insertBefore($heading, $surface);
            $table->setAttribute('aria-labelledby', 'minerva-scheduled-tasks-title');
            $table->removeChild($caption);
        }
        return $fragment->contents();
    }
}

/** Bound the large administrator API reference without changing web services. */
class theme_minerva_core_webservice_renderer extends core_webservice_renderer {
    public function documentation_html($functions, $printableformat, $activatedprotocol,
            $authparams, $parenturl = '/webservice/wsdoc.php') {
        if ($this->page->url->get_path() !== '/admin/webservice/documentation.php' || $printableformat) {
            return parent::documentation_html($functions, $printableformat, $activatedprotocol, $authparams, $parenturl);
        }
        $query = trim(optional_param('minerva_api_search', '', PARAM_TEXT));
        if ($query !== '') {
            $functions = array_filter($functions, static fn($name) =>
                stripos($name, $query) !== false, ARRAY_FILTER_USE_KEY);
        }
        $total = count($functions);
        $perpage = 20;
        $page = min(max(0, optional_param('minerva_api_page', 0, PARAM_INT)),
            max(0, (int) ceil($total / $perpage) - 1));
        $url = new moodle_url($parenturl, ['minerva_api_search' => $query]);
        $form = html_writer::tag('label', get_string('search'), ['for' => 'minerva-api-search']);
        $form .= html_writer::empty_tag('input', ['id' => 'minerva-api-search', 'type' => 'search',
            'name' => 'minerva_api_search', 'value' => $query, 'class' => 'form-control']);
        $form .= html_writer::tag('button', get_string('search'), ['type' => 'submit', 'class' => 'btn btn-primary']);
        $html = html_writer::tag('form', $form, ['action' => (new moodle_url($parenturl))->out(false),
            'method' => 'get', 'class' => 'minerva-api-search']);
        $html .= html_writer::div(get_string('apidoccount', 'theme_minerva', (object) [
            'shown' => min($perpage, max(0, $total - $page * $perpage)), 'total' => $total,
        ]), 'minerva-api-count');
        $pagination = $this->output->paging_bar($total, $page, $perpage, $url, 'minerva_api_page');
        $html .= $pagination;
        $html .= parent::documentation_html(array_slice($functions, $page * $perpage, $perpage, true),
            false, $activatedprotocol, $authparams, $parenturl);
        return $html . $pagination;
    }
}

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
        if ($this->page->pagetype === 'user-profile' && $category->name === 'coursedetails' &&
                isset($category->nodes['courseprofiles'])) {
            $fragment = new \theme_minerva\output\html_fragment($html);
            $heading = $fragment->first('./section/div/h3');
            $details = $fragment->first('.//li[@data-minerva-profile-node="courseprofiles"]/dl');
            $courses = $fragment->first('.//li[@data-minerva-profile-node="courseprofiles"]/dl/dd/ul');
            if ($heading && $details && $courses) {
                $heading->textContent = $category->nodes['courseprofiles']->title;
                $details->parentNode->replaceChild($courses, $details);
                $html = $fragment->contents();
            }
        }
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
