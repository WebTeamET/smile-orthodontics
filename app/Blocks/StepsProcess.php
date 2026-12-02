<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/steps-process: blue band (polygon texture), centred title + optional intro, a grid of
 * numbered step cards (3 per row) and an optional centred button.
 * Figma: Inner Page - Treatments - Invisalign "Steps In The Invisalign Process" (2:7836).
 * Steps are numbered automatically in order (1, 2, 3…).
 *
 * Not in smileorthodontics.com (added for New Patients - First Visit 2:21487 / 2:21606): Snow or
 * white band (cards turn white on Snow, Snow on white), 4 cards per row, texture strength,
 * centred intro, and text-only steps (the card title is optional).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class StepsProcess
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $step = fn (string $title, string $content) => ['title' => $title, 'content' => $content];

        return [
            'title' => ['type' => 'string', 'default' => 'Steps In The Invisalign Process'],
            // Optional paragraph under the title (not used in Figma).
            'content' => ['type' => 'string', 'default' => ''],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_polygon'] ?? 0)],
            // blue = Blue 1 band, Snow cards (Invisalign); snow = Snow band, white cards (First Visit
            // "Making A Plan"); white = white band, Snow cards, no texture ("What To Expect During Your Exam").
            'background' => ['type' => 'string', 'default' => 'blue', 'enum' => ['blue', 'snow', 'white']],
            // Cards per row from 1200px: 3, or 4 (First Visit exam steps).
            'columns' => ['type' => 'number', 'default' => 3],
            // Texture strength in %; 0 = default (77). First Visit dots on Snow: 5.
            'textureOpacity' => ['type' => 'number', 'default' => 0],
            // Centre the intro under the centred title (a one-line intro, e.g. "Your exam with … as follows:").
            'centerText' => ['type' => 'boolean', 'default' => false],
            'steps' => [
                'type' => 'array',
                'default' => [
                    $step(
                        'First Consultation',
                        'At smile Orthodontics, our Invisalign process begins with your first free consultation with Dr. smile in our Barrington, RI, office. Dr. smile will examine your teeth and mouth, take X-rays, and offer the best treatment options for you. Only a certified Invisalign provider such as Dr. smile, can know if Invisalign is right for you.',
                    ),
                    $step(
                        'Invisalign Modeling',
                        'Once Dr. smile decides that Invisalign treatment is your best option, we’ll create a virtual model of your teeth using our iTero scanner. This technology will help guide Dr. smile’s plan to create your custom clear aligners, and it will even create an animated prediction of your Invisalign treatment progress.',
                    ),
                    $step(
                        'Aligner Creation',
                        'Using your X-rays, teeth model, and examination, Dr. smile will outline a plan for using the clear aligners to straighten your teeth. Based on the plan, a series of custom aligners will be created for you. The aligners are made of clear, smooth BPA-free plastic.',
                    ),
                    $step(
                        'Treatment Begins',
                        'About a month after your iTero scan is complete, you’ll visit our Portsmouth or Barrington, RI, office again and begin treatment with your first set of Invisalign aligners. The team at smile Orthodontics will walk you through the treatment plan, make sure you understand how to care for your aligners, and answer any questions you may have. You will wear your aligners 22 of 24 hours each day for optimum results.',
                    ),
                    $step(
                        'Changing Aligners',
                        'After you begin Invisalign treatment, you will change your aligners approximately every two weeks as the pressure from the aligners slowly moves your teeth into their correct position.',
                    ),
                    $step(
                        'Return Visits',
                        'You’ll return to Dr. smile’s Portsmouth or Barrington office every six to eight weeks so that we can monitor your progress, make any adjustments as needed, and answer any new questions you may have about your Invisalign treatment.',
                    ),
                ],
            ],
            // Button under the grid; hidden when text or link is empty.
            'buttonText' => ['type' => 'string', 'default' => 'See Full Instructions'],
            'buttonUrl' => ['type' => 'string', 'default' => ''],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        // Drop empty steps so the numbering has no gaps (a step needs a title or text; First Visit
        // steps are text only).
        $steps = array_values(array_filter(
            array_map(
                fn ($s) => array_merge(['title' => '', 'content' => ''], is_array($s) ? $s : []),
                is_array($a['steps']) ? $a['steps'] : [],
            ),
            fn ($s) => trim(wp_strip_all_tags($s['title'].$s['content'])) !== '',
        ));
        $background = in_array($a['background'], ['snow', 'white'], true) ? $a['background'] : 'blue';

        return view('blocks.steps-process', [
            'title' => $a['title'],
            'content' => $a['content'],
            // No texture on the plain white band (as Common Content).
            'bgImageId' => $background === 'white' ? 0 : (int) $a['bgImageId'],
            'background' => $background,
            'columns' => (int) $a['columns'] === 4 ? 4 : 3,
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'centerText' => (bool) $a['centerText'],
            'steps' => $steps,
            'buttonText' => $a['buttonText'],
            'buttonUrl' => Branding::href((string) $a['buttonUrl']),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
