<?php

namespace App\Blocks;

/**
 * radicle/full-width-image: one photo across the full page width at a fixed height, cropped to
 * fill (object-fit: cover). Figma: New Patients - First Visit office photo strip (2:21605),
 * 1512 × 370. Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class FullWidthImage
{
    public static function attributes(): array
    {
        return [
            'imageId' => ['type' => 'number', 'default' => 0],
            // Height in px from 769px up (Figma: 370) and on phones.
            'height' => ['type' => 'number', 'default' => 370],
            'mobileHeight' => ['type' => 'number', 'default' => 200],
            // Which part stays in view when the photo is cropped: 0 = left/top, 50 = centre, 100 = right/bottom.
            'focusX' => ['type' => 'number', 'default' => 50],
            'focusY' => ['type' => 'number', 'default' => 50],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);
        $imageId = (int) $a['imageId'];
        if (! $imageId || ! wp_attachment_is_image($imageId)) {
            return '';
        }

        return view('blocks.full-width-image', [
            'imageId' => $imageId,
            'height' => max(80, min(1200, (int) $a['height'])),
            'mobileHeight' => max(80, min(800, (int) $a['mobileHeight'])),
            'focusX' => max(0, min(100, (int) $a['focusX'])),
            'focusY' => max(0, min(100, (int) $a['focusY'])),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
