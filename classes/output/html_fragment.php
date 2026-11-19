<?php
// This file is part of Moodle - http://moodle.org/.

namespace theme_minerva\output;

defined('MOODLE_INTERNAL') || die();

/** Transforms already-rendered Moodle HTML before it reaches the browser. */
class html_fragment {
    public \DOMDocument $document;
    public \DOMXPath $xpath;
    public \DOMElement $root;

    public function __construct(string $html) {
        $this->document = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        try {
            $this->document->loadHTML('<?xml encoding="UTF-8"><div id="minerva-fragment">' . $html . '</div>', LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $this->xpath = new \DOMXPath($this->document);
        $this->root = $this->document->getElementById('minerva-fragment');
    }

    public function first(string $expression): ?\DOMNode {
        return $this->xpath->query($expression, $this->root)->item(0);
    }

    public function html(?\DOMNode $node): string {
        return $node ? $this->document->saveHTML($node) : '';
    }

    public function contents(): string {
        $html = '';
        foreach ($this->root->childNodes as $node) {
            $html .= $this->html($node);
        }
        return $html;
    }
}
