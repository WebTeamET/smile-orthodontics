<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasIconCards;

/**
 * radicle/four-icon-card-grid: blue band (smoke texture), centred title + subtitle (blue bar),
 * intro, a row of icon cards (4 per row) and a closing paragraph under the cards.
 * Figma: Retainer "Congratulations On The Removal Of Your Braces" (2:14507).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class FourIconCardGrid
{
    use HasIconCards;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            // blue = Blue 1 band + texture, light text (Retainer); white = white band, dark text, no
            // texture (Elastics "What Should I Expect?").
            'background' => ['type' => 'string', 'default' => 'blue', 'enum' => ['blue', 'white']],
            'title' => ['type' => 'string', 'default' => 'Congratulations on The Removal of Your Braces'],
            'subtitle' => ['type' => 'string', 'default' => '& Your Terrific New Smile!'],
            // Paragraphs are separated by an empty line (two <br>), as in the other blocks.
            'content' => ['type' => 'string', 'default' => ''],
            // [{iconId, title, content}] — 4 per row.
            'cards' => ['type' => 'array', 'default' => []],
            // Paragraph under the cards.
            'closing' => ['type' => 'string', 'default' => ''],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_smoke'] ?? 0)],
            // Texture strength in % (Figma: smoke at 40).
            'textureOpacity' => ['type' => 'number', 'default' => 40],
            // Not in smileorthodontics.com: card outline. blue = Blue 1 (Retainer 2:14507);
            // white = white (New Patients - What To Expect 2:24531).
            'cardBorder' => ['type' => 'string', 'default' => 'blue', 'enum' => ['blue', 'white']],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.four-icon-card-grid', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'content' => $a['content'],
            'cards' => self::iconCards($a['cards']),
            'closing' => $a['closing'],
            'background' => $a['background'] === 'white' ? 'white' : 'blue',
            'bgImageId' => $a['background'] === 'white' ? 0 : (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'cardBorder' => $a['cardBorder'] === 'white' ? 'white' : 'blue',
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
