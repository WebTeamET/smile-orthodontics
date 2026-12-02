<?php

namespace App\Blocks\Core;

use DOMDocument;

class Button
{
    public function render(string $blockContent, array $block): string
    {
        // DOMDocument instead of smileorthodontics.com's Dom\HTMLDocument (PHP 8.4 only; XAMPP runs 8.2).
        // The XML prolog makes libxml read the markup as UTF-8; errors from HTML5 tags are ignored.
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $blockContent, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $anchor = $dom->getElementsByTagName('a')->item(0);

        if (! $anchor) {
            return $blockContent;
        }

        $classes = $block['attrs']['className'] ?? '';

        $href = $anchor->getAttribute('href');
        $rel = $anchor->getAttribute('rel');
        $text = $anchor->textContent;

        $div = $dom->getElementsByTagName('div')->item(0);
        $id = $div ? $div->getAttribute('id') : null;

        $variant = 'primary';
        if (str_contains($block['attrs']['className'] ?? '', 'is-style-outline')) {
            $variant = 'outline';
        }

        return view('blocks.button', [
            'variant' => $variant,
            'classes' => $classes,
            'href' => $href,
            'id' => $id,
            'rel' => $rel,
            'text' => $text,
        ]);
    }
}
