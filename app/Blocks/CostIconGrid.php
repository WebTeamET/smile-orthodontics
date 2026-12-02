<?php

namespace App\Blocks;

/**
 * radicle/cost-icon-grid: centred title, a row of cost cards (100px Blue 3 icon tile + bold
 * amount + uppercase label) and an optional note box with a small footnote.
 * Figma: New Patients - Financial Information "Orthodontic Care Costs" (2:25343).
 * Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class CostIconGrid
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $item = fn (string $icon, string $amount, string $label) => [
            'iconId' => (int) ($media[$icon] ?? 0),
            'title' => $amount,
            'content' => $label,
        ];

        return [
            'title' => ['type' => 'string', 'default' => 'Orthodontic Care Costs'],
            // snow = Snow band + texture, white cards (Figma); white = white band, Snow cards, no texture.
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'white']],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_dots'] ?? 0)],
            // Texture strength in % (Figma: dots at 5).
            'textureOpacity' => ['type' => 'number', 'default' => 5],
            // [{iconId, title = the amount (bold), content = the label (uppercase)}], 3 per row.
            'items' => [
                'type' => 'array',
                'default' => [
                    $item('icon_dollar', '$5,000', '*Average Case Fee'),
                    $item('icon_arrow_down', '$500', 'Down Payment'),
                    $item('icon_calendar', '$125 per month over 24 months', 'Monthly Fee'),
                ],
            ],
            // Note box under the cards (amounts in <strong>); the box is hidden when note and footnote are empty.
            'note' => [
                'type' => 'string',
                'default' => 'If you factor the tax savings from <strong>$2,500</strong> of Flex Spending, this number is just over <strong>$100</strong> per month. Stop and think about it. That comes to <strong>$100</strong> per month over 2 years, which is a low amount for a lifetime of smiles.',
            ],
            // Small print at the bottom of the note box.
            'footnote' => [
                'type' => 'string',
                'default' => '*Case fee and Insurance benefit will vary from individual to individual.',
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);
        $background = $a['background'] === 'white' ? 'white' : 'snow';

        // Cards need an amount or a label; empty rows from the editor are dropped.
        $items = array_values(array_filter(
            array_map(
                fn ($i) => array_merge(['iconId' => 0, 'title' => '', 'content' => ''], is_array($i) ? $i : []),
                is_array($a['items']) ? $a['items'] : [],
            ),
            fn ($i) => trim(wp_strip_all_tags($i['title'].$i['content'])) !== '',
        ));

        return view('blocks.cost-icon-grid', [
            'title' => $a['title'],
            'background' => $background,
            // No texture on the plain white band (as Common Content).
            'bgImageId' => $background === 'white' ? 0 : (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'items' => $items,
            'note' => (string) $a['note'],
            'footnote' => (string) $a['footnote'],
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
