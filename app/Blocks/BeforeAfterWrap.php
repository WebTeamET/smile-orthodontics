<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/before-after-wrap: title, subtitle and intro, then a before/after photo comparison
 * with a draggable divider, then a button (Figma: homepage "Section 6"; behaviour from the
 * "Before & After" frame 2:3329 — handle at ~88% / 50% / 12%).
 * Behaviour: resources/js/before-after.js. Works with mouse, touch and keyboard (arrow keys).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class BeforeAfterWrap
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Before & After'],
            'subtitle' => ['type' => 'string', 'default' => 'We Offer A Variety Of Treatment Options'],
            'content' => [
                'type' => 'string',
                'default' => 'smile Orthodontics treatment options include metal braces, tooth-colored braces, Invisalign, Invisalign Teen, as well as a variety of orthodontic appliances to help straighten your teeth and correct your bite. We also treat all age ranges from seven to seventy-year-olds. Whether the appropriate plan is early orthodontic treatment for our youngest patients, or surgical orthodontic treatment for our adult patients, we have the experience to get the job done.',
            ],
            'beforeImageId' => ['type' => 'number', 'default' => (int) ($media['before_after_before'] ?? 0)],
            'afterImageId' => ['type' => 'number', 'default' => (int) ($media['before_after_after'] ?? 0)],
            'beforeLabel' => ['type' => 'string', 'default' => 'Before'],
            'afterLabel' => ['type' => 'string', 'default' => 'After'],
            // Where the divider starts, in % from the left (Figma homepage: 88).
            'startPosition' => ['type' => 'number', 'default' => 88],
            'buttonText' => ['type' => 'string', 'default' => 'Other Patient Results'],
            'buttonUrl' => ['type' => 'string', 'default' => '/before-after/'],
            // Not in smileorthodontics.com (Before & After page, Figma 2:30507): band colour and texture.
            // snow = the homepage look; blue = Blue 1 with light title; white = plain.
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'white', 'blue']],
            'bgImageId' => ['type' => 'number', 'default' => 0],
            // Texture strength in %; 0 = no texture.
            'textureOpacity' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. More cases [{beforeImageId, afterImageId}]: replaces the single
            // pair above; with two or more, round arrows beside the photo step through them.
            'cases' => ['type' => 'array', 'default' => []],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $cases = [];
        foreach (is_array($a['cases']) ? $a['cases'] : [] as $case) {
            $case = array_merge(['beforeImageId' => 0, 'afterImageId' => 0], is_array($case) ? $case : []);
            if ((int) $case['beforeImageId'] && (int) $case['afterImageId']) {
                $cases[] = ['before' => (int) $case['beforeImageId'], 'after' => (int) $case['afterImageId']];
            }
        }
        if (! $cases && (int) $a['beforeImageId'] && (int) $a['afterImageId']) {
            $cases[] = ['before' => (int) $a['beforeImageId'], 'after' => (int) $a['afterImageId']];
        }

        return view('blocks.before-after-wrap', [
            'cases' => $cases,
            'background' => in_array($a['background'], ['white', 'blue'], true) ? $a['background'] : 'snow',
            'bgImageId' => (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'content' => $a['content'],
            'beforeImageId' => (int) $a['beforeImageId'],
            'afterImageId' => (int) $a['afterImageId'],
            'beforeLabel' => $a['beforeLabel'],
            'afterLabel' => $a['afterLabel'],
            'startPosition' => max(0, min(100, (int) $a['startPosition'])),
            'buttonText' => $a['buttonText'],
            'buttonUrl' => Branding::href((string) $a['buttonUrl']),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
