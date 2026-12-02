<?php

namespace App\Blocks\Core;

use WP_HTML_Tag_Processor;

/**
 * Image block "Expand on click" (Image toolbar → Link → Expand on click) opens the theme's popup
 * (partials/image-zoom-dialog, resources/js/image-zoom.js) instead of WordPress's lightbox.
 *
 * WordPress's lightbox only scales the image to fit the screen, which hardly enlarges a wide image
 * on a phone (the elastics chart on Traditional Braces: ~260px in the FAQ, ~360px fitted). The
 * theme's popup shows it at full size and lets it scroll sideways instead.
 */
class ImageZoom
{
    /**
     * render_block_data: switch WordPress's lightbox off for these images (so its script and
     * overlay aren't loaded) and mark them for the theme's popup.
     */
    public function prepare(array $block): array
    {
        if (($block['blockName'] ?? '') === 'core/image' && ($block['attrs']['lightbox']['enabled'] ?? false) === true) {
            $block['attrs']['lightbox']['enabled'] = false;
            $block['attrs']['themeImageZoom'] = true;
        }

        return $block;
    }

    /**
     * render_block_core/image: wrap the image in a link to the full-size file that opens the popup.
     * Without JS the link simply opens the file.
     */
    public function render(string $blockContent, array $block): string
    {
        if (empty($block['attrs']['themeImageZoom'])) {
            return $blockContent;
        }

        // A linked image keeps its own link (WordPress only offers "Expand on click" without one).
        if (preg_match('/<a\b[^>]*>\s*<img\b/i', $blockContent)) {
            return $blockContent;
        }

        if (! preg_match('/<img\b[^>]*>/i', $blockContent, $match, PREG_OFFSET_CAPTURE)) {
            return $blockContent;
        }

        [$img, $offset] = $match[0];

        $tags = new WP_HTML_Tag_Processor($img);
        $tags->next_tag();
        $alt = trim((string) $tags->get_attribute('alt'));

        // Full-size file and its real size (the popup's "100%"); falls back to the shown file.
        $full = ! empty($block['attrs']['id']) ? wp_get_attachment_image_src((int) $block['attrs']['id'], 'full') : false;
        $src = $full[0] ?? (string) $tags->get_attribute('src');
        $width = (int) ($full[1] ?? 0);
        $height = (int) ($full[2] ?? 0);

        $trigger = view('partials.image-zoom-trigger', [
            'image' => $img,
            'src' => $src,
            'width' => $width > 1 && $height > 1 ? $width : 0,
            'height' => $width > 1 && $height > 1 ? $height : 0,
            'label' => $alt !== ''
                /* translators: %s: the image's alt text. */
                ? sprintf(__('Enlarge image: %s', 'sage'), $alt)
                : __('Enlarge image', 'sage'),
        ])->render();

        return substr_replace($blockContent, $trigger, $offset, strlen($img));
    }
}
