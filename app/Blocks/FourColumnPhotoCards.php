<?php

namespace App\Blocks;

/**
 * radicle/four-column-photo-cards: a grid of open cards (photo, centred H3 title, paragraph; no card box,
 * no button), 4 per row, on a Snow band with a tiled texture or on white. Optional centred title +
 * intro above it. Figma: Common Orthodontic Problems "Section 10" (2:27660). Not in
 * smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class FourColumnPhotoCards
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $card = fn (string $key, string $title, string $content) => [
            'imageId' => (int) ($media[$key] ?? 0),
            'title' => $title,
            'content' => $content,
        ];

        return [
            // Optional; Figma's grid has neither (it follows the "Types Of Orthodontic Problems" band).
            'title' => ['type' => 'string', 'default' => ''],
            'content' => ['type' => 'string', 'default' => ''],
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'white']],
            // Snow band texture, multiplied: repeated at textureTile px wide (Figma "Tile" fill, 819),
            // or stretched over the band when 0. Strength in % (Figma 10).
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_hex_lines'] ?? 0)],
            'textureTile' => ['type' => 'number', 'default' => 819],
            'textureOpacity' => ['type' => 'number', 'default' => 10],
            // Cards per row from 1200px: 4 (Figma) or 3.
            'columns' => ['type' => 'number', 'default' => 4],
            // {imageId, title, content}; content may hold links.
            'cards' => [
                'type' => 'array',
                'default' => [
                    $card(
                        'problem_crossbite',
                        'Crossbite',
                        'A crossbite is when your upper teeth sit inside your lower teeth. You may also have a crossbite if one or two of the top front teeth sit behind the bottom teeth when you bite down. This problem can potentially cause jaw discomfort and misalignment and needs to be addressed by <a href="/comprehensive-orthodontics-treatment/">orthodontic treatment</a>.',
                    ),
                    $card(
                        'problem_crowding',
                        'Crowding',
                        'When teeth have insufficient room to erupt, this is considered crowding. Crowding can cause bite issues as well as tooth decay. Before receiving orthodontic treatment, teeth may need to be extracted. An expander may be used to help jump start orthodontic treatment as well.',
                    ),
                    $card(
                        'problem_midlines',
                        'Midlines',
                        'If there isn’t a straight line from the bridge of your nose to the bottom of your teeth, then you have a midline problem. If your upper teeth are not lined up with your bottom teeth, this causes improper bites. Improper bites, with time, can cause strain on your jaw and force you to require more serious orthodontic procedures. Addressing off midlines can prevent future pain and a more costly treatment.',
                    ),
                    $card(
                        'problem_openbite',
                        'Openbite',
                        'An openbite is a common orthodontic problem where the upper and lower front teeth do not overlap. If you have an open bite problem, you can probably stick your tongue between your teeth while you bite down. This is a cosmetic problem that can lead to chewing problems as well as other habits like tongue thrusting.',
                    ),
                    $card(
                        'problem_overbite',
                        'Overbite',
                        'If you bite down and your front teeth cover your lower teeth too much, you may have an overbite problem. Excessive overbites can cause the lower teeth to hit the roof of your mouth. This can become painful and damage your teeth or gums.',
                    ),
                    $card(
                        'problem_protrusion',
                        'Protrusion',
                        'If your upper teeth stick out too far forward or your lower teeth do not extend forward enough, then you have a protrusion problem. This problem is more common in the upper jaw and can cause damage and injury to your lower teeth or cause your jaw to grow unevenly.',
                    ),
                    $card(
                        'problem_spacing',
                        'Spacing',
                        'When there is too much room between teeth, you have spacing problems. Spacing problems can also be caused by having missing teeth or if your dental arch is too wide. Not only is this cosmetically unattractive, but it is a way for food to get stuck between your teeth and can potentially cause gum disease or even tooth damage.',
                    ),
                    $card(
                        'problem_underbite',
                        'Underbite',
                        'An underbite is when your lower jaw outgrows the upper jaw, leading the lower teeth to protrude in front of the upper teeth. It is best to diagnose and treat this problem early. The longer this problem goes untreated, problems with your jaw and bite can occur, including damage to the health of your teeth and gums.',
                    ),
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);
        $snow = $a['background'] !== 'white';

        $cards = array_values(array_filter(
            array_map(
                fn ($c) => array_merge(['imageId' => 0, 'title' => '', 'content' => ''], is_array($c) ? $c : []),
                is_array($a['cards']) ? $a['cards'] : [],
            ),
            fn ($c) => trim(wp_strip_all_tags($c['title'])) !== '' || $c['imageId'],
        ));

        return view('blocks.four-column-photo-cards', [
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'background' => $snow ? 'snow' : 'white',
            // No texture on the plain white band.
            'bgImageId' => $snow ? (int) $a['bgImageId'] : 0,
            'textureTile' => max(0, min(2000, (int) $a['textureTile'])),
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'columns' => (int) $a['columns'] === 3 ? 3 : 4,
            'cards' => $cards,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
