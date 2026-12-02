<?php

namespace App\Blocks;

/**
 * radicle/testimonials: centred title over three Snow quote cards (quote marks, text, name at the
 * bottom right) on a textured Blue 1 band. Figma: Barrington Office "Section 2" (2:23047).
 * Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class Testimonials
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $item = fn (string $quote, string $name) => ['quote' => $quote, 'name' => $name];

        return [
            'title' => ['type' => 'string', 'default' => 'See What People Are Saying About Us!'],
            // [{quote, name}], three per row on desktop.
            'items' => [
                'type' => 'array',
                'default' => [
                    $item('I love smile Orthodontics! My whole family has been coming here for years, and Dr. smile and his team have helped all of us achieve beautiful, straight smiles. Thank you for making my teeth look amazing and giving me such a huge confidence boost. I couldn’t be more grateful!', 'Nicole Smith'),
                    $item('Dr. smile and his staff are all amazing. They made me feel comfortable and set my mind at ease when I began the invisalign process. If anyone is nervous, I highly recommend coming here. They will take good care of you!', 'Kelly Pavao'),
                    $item('Dr smile &amp; all the staff are Amazing! Always there when you need them and always so kind. So grateful my daughter Kailyn went here for her braces. Definitely recommend them to everyone. Kailyn loves her new smile!', 'Kim Debney'),
                ],
            ],
            // Band texture, drawn as is (the Blue 1 colour is baked in, as on Contact Us).
            'textureId' => ['type' => 'number', 'default' => (int) ($media['texture_contact_blue'] ?? 0)],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.testimonials', [
            'title' => $a['title'],
            'items' => array_values(array_filter(
                array_map(
                    fn ($i) => array_merge(['quote' => '', 'name' => ''], is_array($i) ? $i : []),
                    is_array($a['items']) ? $a['items'] : [],
                ),
                fn ($i) => trim(wp_strip_all_tags($i['quote'])) !== '',
            )),
            'textureId' => (int) $a['textureId'],
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
