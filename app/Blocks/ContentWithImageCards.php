<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/content-with-image-cards: homepage "Welcome To smile Orthodontics" (Figma: Section 1).
 * Title + subtitle + intro paragraph, then a row of treatment cards
 * (image, title, button). At 992px and below the cards become a Swiper slider with arrows.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ContentWithImageCards
{
    public static function attributes(): array
    {
        return [
            'title' => ['type' => 'string', 'default' => 'Welcome to smile Orthodontics'],
            'subtitle' => ['type' => 'string', 'default' => 'Orthodontist in Barrington & Portsmouth, RI'],
            'content' => [
                'type' => 'string',
                'default' => 'At smile Orthodontics, patients receive care from Dr. Jordan smile, a board-certified orthodontist known for his commitment to precision, comfort, and long-lasting results. With advanced training and experience treating a wide range of orthodontic concerns, Dr. smile takes a personalized approach to every smile, ensuring each patient receives the attention and expertise they deserve. With offices in Barrington and Portsmouth, our team specializes in Invisalign, braces, and advanced treatment options designed for comfort, efficiency, and long-lasting results.',
            ],
            'cards' => ['type' => 'array', 'default' => self::defaultCards()],
        ];
    }

    /** The four Figma cards. Images come from the media library (seeded), not theme files. */
    public static function defaultCards(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $card = fn (string $key, string $title, string $url) => [
            'imageId' => (int) ($media[$key] ?? 0),
            'title' => $title,
            'buttonText' => 'Learn More',
            'buttonUrl' => $url,
        ];

        return [
            $card('card_invisalign', 'Invisalign', '/treatments/invisalign/'),
            $card('card_invisalign_teen', 'Invisalign Teen/Kids', '/treatments/invisalign-teen/'),
            $card('card_metal_braces', 'Metal Braces', '/treatments/traditional-braces/'),
            $card('card_ceramic_braces', 'Ceramic Braces', '/treatments/ceramic-braces/'),
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        // Drop cards the editor left completely empty.
        $cards = array_values(array_filter(
            is_array($a['cards']) ? $a['cards'] : [],
            fn ($c) => is_array($c) && (($c['title'] ?? '') !== '' || ! empty($c['imageId'])),
        ));

        return view('blocks.content-with-image-cards', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'content' => $a['content'],
            'cards' => array_map(function ($c) {
                $c = array_merge(['imageId' => 0, 'title' => '', 'buttonText' => '', 'buttonUrl' => ''], $c);
                $c['buttonUrl'] = Branding::href((string) $c['buttonUrl']);

                return $c;
            }, $cards),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
