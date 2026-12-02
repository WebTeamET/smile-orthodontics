<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasIconCards;

/**
 * radicle/retainer-instruction: Snow band (wave texture), centred title + intro, then groups of
 * white icon cards, each under its own heading (3 per row, last row centred), and a closing note
 * (bold title, text, bold line). Figma: Retainer "Retainer Instructions" (2:14728).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class RetainerInstruction
{
    use HasIconCards;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Retainer Instructions'],
            'content' => ['type' => 'string', 'default' => ''],
            // [{title, cards: [{iconId, title, content}]}] e.g. "Key Care Instructions", "Cleaning Your Retainer".
            'groups' => ['type' => 'array', 'default' => []],
            // Closing note under the groups (Figma: "Important" …).
            'noteTitle' => ['type' => 'string', 'default' => 'Important'],
            'noteContent' => ['type' => 'string', 'default' => ''],
            // Bold line at the very end (e.g. "PLEASE BRING YOUR RETAINERS TO EVERY APPOINTMENT!").
            'footnote' => ['type' => 'string', 'default' => ''],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_waves'] ?? 0)],
            // Texture strength in % (Figma: waves at 20).
            'textureOpacity' => ['type' => 'number', 'default' => 20],
            // Not in smileorthodontics.com. stacked = icon above the text (Retainer); row = icon beside the
            // text, vertically centred, with 40px between the parts (Adult Orthodontics "The Difference
            // From Adolescent Orthodontics", Figma 2:31910).
            'cardLayout' => ['type' => 'string', 'default' => 'stacked', 'enum' => ['stacked', 'row']],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $groups = array_map(
            fn ($g) => [
                'title' => (string) ($g['title'] ?? ''),
                'cards' => self::iconCards($g['cards'] ?? []),
            ],
            is_array($a['groups']) ? array_filter($a['groups'], 'is_array') : [],
        );
        // Skip groups with neither a heading nor cards.
        $groups = array_values(array_filter(
            $groups,
            fn ($g) => $g['cards'] || trim(wp_strip_all_tags($g['title'])) !== '',
        ));

        return view('blocks.retainer-instruction', [
            'title' => $a['title'],
            'content' => $a['content'],
            'groups' => $groups,
            'noteTitle' => $a['noteTitle'],
            'noteContent' => $a['noteContent'],
            'footnote' => $a['footnote'],
            'bgImageId' => (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'cardLayout' => $a['cardLayout'] === 'row' ? 'row' : 'stacked',
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
