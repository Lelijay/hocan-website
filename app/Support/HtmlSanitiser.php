<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Removes anything dangerous from editor-supplied HTML.
 *
 * Rich text is written by administrators, but the panel is a web form like any
 * other: a compromised or careless account must not be able to store a script
 * that runs for every visitor. Everything is stripped except a small allowlist
 * of formatting tags, and links and images may only use safe schemes.
 */
class HtmlSanitiser
{
    /** Tags that are removed together with their contents. */
    private const DROP_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input',
        'button', 'select', 'textarea', 'link', 'meta', 'base', 'svg',
        'math', 'noscript', 'template',
    ];

    /** Tags that are kept. */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li',
        'h2', 'h3', 'h4', 'blockquote', 'a', 'img', 'figure', 'figcaption',
        'hr', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    /** Attributes that are kept, and the tags they are allowed on. */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan'],
    ];

    private const SAFE_SCHEMES = ['http', 'https', 'mailto', 'tel'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');

        $previous = libxml_use_internal_errors(true);

        // The wrapper gives libxml a single root to work with and stops it
        // inventing <html> and <body> tags around the fragment.
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="sanitiser-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('sanitiser-root');

        if (! $root) {
            return '';
        }

        self::walk($root);

        $output = '';

        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    private static function walk(DOMNode $node): void
    {
        // Take a snapshot: the live list changes as nodes are removed.
        $children = iterator_to_array($node->childNodes);

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                continue; // text nodes are kept as they are
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::DROP_TAGS, true)) {
                $node->removeChild($child);

                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unknown formatting: keep the words, drop the element.
                self::walk($child);

                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }

                $node->removeChild($child);

                continue;
            }

            self::cleanAttributes($child, $tag);
            self::walk($child);
        }
    }

    private static function cleanAttributes(DOMElement $element, string $tag): void
    {
        $allowed = self::ALLOWED_ATTRIBUTES[$tag] ?? [];

        $attributes = [];

        foreach ($element->attributes as $attribute) {
            $attributes[] = $attribute->nodeName;
        }

        foreach ($attributes as $name) {
            $lower = strtolower($name);

            if (! in_array($lower, $allowed, true)) {
                $element->removeAttribute($name);

                continue;
            }

            if ($lower === 'href' || $lower === 'src') {
                if (! self::isSafeUrl((string) $element->getAttribute($name))) {
                    $element->removeAttribute($name);
                }
            }
        }

        // Links that open a new tab must not leak the referrer or the opener.
        if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        $url = trim($url);

        if ($url === '') {
            return false;
        }

        // Relative and root-relative links are fine.
        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $colon = strpos($url, ':');

        if ($colon === false) {
            return true; // e.g. "page.html" or "images/photo.jpg"
        }

        $scheme = strtolower(substr($url, 0, $colon));

        return in_array($scheme, self::SAFE_SCHEMES, true);
    }
}
