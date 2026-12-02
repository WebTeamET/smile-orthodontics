<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/image-content-cards: texture band with a centred title + intro and a grid of cards
 * (photo, title, paragraph, button). Figma: Inner Page - Treatments "Section 2" (2:6241).
 * Desktop: 3 per row. Below 1200: the same card slider as the homepage card rows (slider.js).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ImageContentCards
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $card = fn (string $key, string $title, string $content, string $url) => [
            'imageId' => (int) ($media[$key] ?? 0),
            'title' => $title,
            'content' => $content,
            'buttonText' => 'Learn More',
            'buttonUrl' => $url,
        ];

        return [
            // blue = Blue 1 band, light title (Figma); snow = Snow band, dark title;
            // white = plain white band, no texture (Appliances "Orthodontic Appliances").
            'background' => ['type' => 'string', 'default' => 'blue', 'enum' => ['blue', 'snow', 'white']],
            // Intro paragraph: center (Treatments, one line) or left (Appliances, long intro;
            // the title stays centred either way).
            'textAlign' => ['type' => 'string', 'default' => 'center', 'enum' => ['center', 'left']],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_polygon'] ?? 0)],
            // Not in smileorthodontics.com. normal = draw the texture as is, at full strength, instead of
            // multiplying it over the band: for a texture with the band colour already baked in
            // (Treatment for All Ages texture_streaks_blue, Figma's "Color" blend).
            'textureBlend' => ['type' => 'string', 'default' => 'multiply', 'enum' => ['multiply', 'normal']],
            'title' => ['type' => 'string', 'default' => 'Our Treatments'],
            'content' => [
                'type' => 'string',
                'default' => 'Dr. Jordan smile is excited to provide the following treatments:',
            ],
            'cards' => [
                'type' => 'array',
                'default' => [
                    $card(
                        'card_metal_braces',
                        'Traditional Braces',
                        'We use the highest quality braces available because we want to make a difference in treatment’s precision, accuracy, and efficiency. Metal braces are one of the most durable orthodontic treatments, and they are effective for a wide variety of orthodontic issues.',
                        '/treatments/traditional-braces/',
                    ),
                    $card(
                        'card_ceramic_braces',
                        'Ceramic Braces',
                        'These are an extremely popular treatment option for our late teen patients, as well as individuals considering adult braces. Ceramic braces function like metal braces but use brackets made from ceramic rather than metal. As a result, they are a more discreet option for patients who may be concerned about the aesthetic appearance of metal braces.',
                        '/treatments/ceramic-braces/',
                    ),
                    $card(
                        'card_invisalign',
                        'Invisalign',
                        'Invisalign is a rapidly growing treatment option for patients in need of adult braces. Using a series of custom-fitted, clear, removable aligners, the Invisalign technology can move your teeth into optimal positions without the use of metal braces. Invisalign aligners are nearly undetectable to the eye, making them a discreet and effective adult braces option.',
                        '/treatments/invisalign/',
                    ),
                    $card(
                        'card_invisalign_teen',
                        'Invisalign Teen',
                        'Invisalign Teen uses the same technology as Invisalign but is catered specifically to teenagers, allowing for more versatility. This form of the system may include “eruption tabs,” which hold spaces for teeth that have not yet erupted.',
                        '/treatments/invisalign-teen/',
                    ),
                    $card(
                        'card_invisalign_first',
                        'Invisalign First',
                        'Designed with growing smiles in mind. Invisalign First offers a comfortable, removable, and nearly invisible way to address orthodontic concerns in younger children while their teeth and jaws are still developing.',
                        '/treatments/invisalign-first/',
                    ),
                    $card(
                        'card_all_ages',
                        'Treatment For All Ages',
                        'Great smiles don’t have an age limit. Whether your child is just beginning to develop their permanent teeth, your teen is ready for braces or aligners, or you’re an adult looking to transform your smile, we offer personalized treatment for every stage of life.',
                        '/treatments/treatment-for-all-ages/',
                    ),
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $cards = array_values(array_filter(
            array_map(
                function ($c) {
                    $c = array_merge(
                        ['imageId' => 0, 'title' => '', 'content' => '', 'buttonText' => '', 'buttonUrl' => ''],
                        is_array($c) ? $c : [],
                    );
                    $c['buttonUrl'] = Branding::href((string) $c['buttonUrl']);

                    return $c;
                },
                is_array($a['cards']) ? $a['cards'] : [],
            ),
            fn ($c) => $c['title'] !== '' || $c['imageId'],
        ));

        return view('blocks.image-content-cards', [
            'background' => in_array($a['background'], ['snow', 'white'], true) ? $a['background'] : 'blue',
            // No texture on the plain white band.
            'bgImageId' => $a['background'] === 'white' ? 0 : (int) $a['bgImageId'],
            'textureBlend' => $a['textureBlend'] === 'normal' ? 'normal' : 'multiply',
            'textAlign' => $a['textAlign'] === 'left' ? 'left' : 'center',
            'title' => $a['title'],
            'content' => $a['content'],
            'cards' => $cards,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
