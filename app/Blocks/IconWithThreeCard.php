<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasIconCards;

/**
 * radicle/icon-with-three-card: blue band (smoke texture), centred title + optional intro and a
 * grid of cards, 3 per row — each a 100px Blue 3 tile with a white icon, an optional title and
 * text. Figma: Phase 1 Space Maintainer "Key Care Instructions" (2:11752).
 * Icons are media-library images (SVG or PNG), shown 72px inside the tile.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class IconWithThreeCard
{
    use HasIconCards;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Key Care Instructions'],
            // Optional paragraph under the title (not used in Figma).
            'content' => ['type' => 'string', 'default' => ''],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_smoke'] ?? 0)],
            // Texture strength in % (Figma: smoke at 40).
            'textureOpacity' => ['type' => 'number', 'default' => 40],
            // [{iconId, title, content}]; cards without icon, title and text are skipped.
            'cards' => ['type' => 'array', 'default' => []],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.icon-with-three-card', [
            'title' => $a['title'],
            'content' => $a['content'],
            'bgImageId' => (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'cards' => self::iconCards($a['cards']),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
