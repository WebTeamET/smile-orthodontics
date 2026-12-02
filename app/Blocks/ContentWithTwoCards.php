<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/content-with-two-cards: centred title + intro over two wide cards (photo, title, long text,
 * optional button) on a Blue / Snow / white band with an optional texture.
 * Figma: Comprehensive Orthodontics Treatment "Who Is Comprehensive Treatment Right For?" (2:27106).
 * Two per row from 993px, one per row below. Never a slider and the text is never cut.
 * Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ContentWithTwoCards
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $card = fn (string $key, string $title, string $content) => [
            'imageId' => (int) ($media[$key] ?? 0),
            'title' => $title,
            'content' => $content,
            'buttonText' => '',
            'buttonUrl' => '',
        ];

        return [
            // blue = Blue 1 band, light title (Figma); snow = Snow band, white cards; white = plain.
            'background' => ['type' => 'string', 'default' => 'blue', 'enum' => ['blue', 'snow', 'white']],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_circles_gray'] ?? 0)],
            // Texture strength in % (multiplied over the band colour). Circles on Blue: 100.
            'textureOpacity' => ['type' => 'number', 'default' => 100],
            // Intro paragraph: left (long intro, Figma) or center; the title stays centred.
            'textAlign' => ['type' => 'string', 'default' => 'left', 'enum' => ['center', 'left']],
            'title' => ['type' => 'string', 'default' => 'Who Is Comprehensive Treatment Right For?'],
            'content' => [
                'type' => 'string',
                'default' => 'Comprehensive orthodontic treatment is appropriate for the majority of orthodontic patients — including most teenagers and adults who have all or nearly all of their permanent teeth. If there are questions about whether comprehensive treatment or two-phase treatment is more appropriate for your child, Dr. smile will evaluate the full picture and advise accordingly.',
            ],
            // [{imageId, title, content, buttonText, buttonUrl}]; paragraphs separated by <br><br>.
            'cards' => [
                'type' => 'array',
                'default' => [
                    $card(
                        'comprehensive_teens',
                        'Teenagers',
                        'Teenagers are the most common candidates for comprehensive treatment. By early adolescence, most patients have a full set of permanent teeth in place, and the combination of full eruption and active jaw growth creates ideal conditions for treatment.',
                    ),
                    $card(
                        'comprehensive_adults',
                        'Adults',
                        'Adults are an increasingly large and important part of orthodontic practice. Invisalign and ceramic braces in particular have made treatment far more compatible with professional and social life for adult patients.',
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

        return view('blocks.content-with-two-cards', [
            'background' => in_array($a['background'], ['snow', 'white'], true) ? $a['background'] : 'blue',
            // No texture on the plain white band.
            'bgImageId' => $a['background'] === 'white' ? 0 : (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'textAlign' => $a['textAlign'] === 'center' ? 'center' : 'left',
            'title' => $a['title'],
            'content' => $a['content'],
            'cards' => $cards,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
