<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/content-lists-image: title + text, then groups of a subheading and a numbered list, buttons,
 * beside a tall photo (right or left, so sections can zigzag).
 * Figma: Barrington Office "Directions to the Barrington Office" (2:23138). Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ContentListsImage
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Directions to the<br>Barrington Office'],
            'content' => [
                'type' => 'string',
                'default' => 'Our Barrington office is conveniently located on County Road across from the Shaw’s Plaza. Serving Barrington, Bristol, Warren and Riverside, RI.',
            ],
            // [{title, items: string[]}]: 24px subheading, then a numbered list.
            'groups' => [
                'type' => 'array',
                'default' => [
                    [
                        'title' => 'From the North (Providence, East Providence, or points north)',
                        'items' => [
                            'Take I-195 East toward Cape Cod.',
                            'Take Exit 7 for Route 114 South (Wampanoag Trail).',
                            'Follow Route 114 South toward Barrington.',
                            'Continue as Wampanoag Trail becomes County Road.',
                            'Continue through Barrington toward the town center. 147 County Road is on the right-hand side, near the commercial offices and businesses along County Road.',
                        ],
                    ],
                    [
                        'title' => 'From the South (Bristol, Warren, or Newport)',
                        'items' => [
                            'From Bristol or Warren, take Route 114 North toward Barrington.',
                            'Continue onto County Road as you enter Barrington.',
                            'Proceed north through Barrington along County Road.',
                            'Look for 147 County Road, on the commercial stretch of the road. The address is in a professional office building with multiple suites.',
                        ],
                    ],
                ],
            ],
            'buttons' => [
                'type' => 'array',
                'default' => [['text' => 'Google Maps', 'url' => 'https://maps.google.com/?cid=15336868101439023578']],
            ],
            'imageId' => ['type' => 'number', 'default' => (int) ($media['office_barrington_3'] ?? 0)],
            'imagePosition' => ['type' => 'string', 'default' => 'right', 'enum' => ['left', 'right']],
            // Photo height on desktop (width 616): 1000 = Barrington directions, 600 = Oral Hygiene brushing.
            'imageHeight' => ['type' => 'number', 'default' => 1000],
            'background' => ['type' => 'string', 'default' => 'white', 'enum' => ['white', 'snow']],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $groups = [];
        foreach (is_array($a['groups']) ? $a['groups'] : [] as $g) {
            $g = array_merge(['title' => '', 'items' => []], is_array($g) ? $g : []);
            $items = array_values(array_filter(
                array_map('strval', is_array($g['items']) ? $g['items'] : []),
                fn ($i) => trim(wp_strip_all_tags($i)) !== '',
            ));
            if (trim(wp_strip_all_tags($g['title'])) !== '' || $items) {
                $groups[] = ['title' => $g['title'], 'items' => $items];
            }
        }

        $buttons = [];
        foreach (is_array($a['buttons']) ? $a['buttons'] : [] as $b) {
            $b = array_merge(['text' => '', 'url' => ''], is_array($b) ? $b : []);
            $url = Branding::href(trim((string) $b['url']));
            if (trim(wp_strip_all_tags($b['text'])) !== '' && $url !== '') {
                // Links to other sites open in a new tab.
                $external = str_starts_with($url, 'http') && ! str_starts_with($url, home_url());
                $buttons[] = ['text' => $b['text'], 'url' => $url, 'external' => $external];
            }
        }

        return view('blocks.content-lists-image', [
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'groups' => $groups,
            'buttons' => $buttons,
            'imageId' => (int) $a['imageId'],
            'imagePosition' => $a['imagePosition'] === 'left' ? 'left' : 'right',
            'imageHeight' => max(300, min(1200, (int) $a['imageHeight'])),
            'background' => $a['background'] === 'snow' ? 'snow' : 'white',
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
