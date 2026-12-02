<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/image-title-cards: homepage "Orthodontic Treatments" (Figma: Section 7).
 * Title + subtitle, then tall photo cards with a white fading title bar near the top.
 * Each whole card is a link. At 768px and below the cards become a Swiper slider with arrows.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ImageTitleCards
{
    public static function attributes(): array
    {
        return [
            'title' => ['type' => 'string', 'default' => 'Orthodontic Treatments'],
            'subtitle' => ['type' => 'string', 'default' => 'At Any Stage of Life'],
            'cards' => ['type' => 'array', 'default' => self::defaultCards()],
        ];
    }

    /** The three Figma cards. Images come from the media library (seeded), not theme files. */
    public static function defaultCards(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $card = fn (string $key, string $title, string $url) => [
            'imageId' => (int) ($media[$key] ?? 0),
            'title' => $title,
            'url' => $url,
        ];

        return [
            $card('treatment_children', 'Early Treatment For Children', '/early-treatment-for-children/'),
            $card('treatment_teen', 'Teen Orthodontics', '/teen-orthodontics/'),
            $card('treatment_adult', 'Adult Orthodontics', '/adult-orthodontics/'),
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $cards = array_values(array_filter(
            is_array($a['cards']) ? $a['cards'] : [],
            fn ($c) => is_array($c) && (($c['title'] ?? '') !== '' || ! empty($c['imageId'])),
        ));

        return view('blocks.image-title-cards', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'cards' => array_map(function ($c) {
                $c = array_merge(['imageId' => 0, 'title' => '', 'url' => ''], $c);
                $c['url'] = Branding::href((string) $c['url']);

                return $c;
            }, $cards),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
