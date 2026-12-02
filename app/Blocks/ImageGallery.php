<?php

namespace App\Blocks;

/**
 * radicle/image-gallery: centred title + text over a photo slider (prev / next arrows on its edges)
 * with a row of thumbnails under it; the active thumbnail is outlined. Swiper (resources/js/slider.js,
 * [data-gallery-slider]). Snow band with a tiled texture, or white.
 * Figma: Barrington Office "Section 6" (2:23012). Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ImageGallery
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Our Barrington Office'],
            'content' => [
                'type' => 'string',
                'default' => 'Our modern and spacious Barrington office is located in Barrington center across from the Shaw’s plaza. We are easily accessible from Riverside, Barrington, Warren, Bristol, RI and Swansea, MA.',
            ],
            // Media-library image IDs, in slide order (alt text comes from the library).
            'images' => [
                'type' => 'array',
                'default' => array_values(array_filter(array_map(
                    fn ($i) => (int) ($media["office_barrington_{$i}"] ?? 0),
                    range(1, 7),
                ))),
                'items' => ['type' => 'number'],
            ],
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'white']],
            // Snow band texture, tiled (Figma: 10% multiply, tile 819px wide).
            'textureId' => ['type' => 'number', 'default' => (int) ($media['texture_crosshatch'] ?? 0)],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);
        $snow = $a['background'] !== 'white';

        return view('blocks.image-gallery', [
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'images' => array_values(array_filter(
                array_map('intval', is_array($a['images']) ? $a['images'] : []),
                fn ($id) => $id && wp_attachment_is_image($id),
            )),
            'background' => $snow ? 'snow' : 'white',
            'textureUrl' => $snow && $a['textureId'] ? (string) wp_get_attachment_image_url((int) $a['textureId'], 'full') : '',
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
