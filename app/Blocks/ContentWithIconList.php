<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/content-with-icon-list: homepage "Latest & Greatest Technology" (Figma: Section 3).
 * Left: title, paragraphs, button. Right: light-blue cards with the tooth icon, a title and text.
 * Stacks below 1024px; on mobile the icon sits next to the card title.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ContentWithIconList
{
    public static function attributes(): array
    {
        return [
            'title' => ['type' => 'string', 'default' => 'Latest & Greatest Technology'],
            'content' => [
                'type' => 'string',
                // Paragraphs are separated by an empty line (two <br>), as in Figma.
                'default' => 'At smile Orthodontics, we believe in using the latest techniques to provide the highest level of treatment to our patients, focusing on accelerated orthodontic treatment. With the iCat 3D imaging system, we are able to gather diagnostic information previously unattainable with conventional imaging techniques. The iTero digital scanner allows us to eliminate the need for messy impressions, and ensure ideally fitting aligners and orthodontic appliances. By offering the latest treatment “acceleration” technology such as Acceledent Aura, we are able to help our patients achieve their ideal smile as efficiently as possible.<br><br>Staying on the “cutting edge” of technology gives us the ability to provide the most accurate diagnosis, and deliver treatment in the most efficient and accurate manner possible. We believe that our patients deserve the highest quality, and are therefore committed to providing the most current treatment options offered today.',
            ],
            'buttonText' => ['type' => 'string', 'default' => 'Explore Our Technologies'],
            'buttonUrl' => ['type' => 'string', 'default' => '/technology/'],
            'cards' => [
                'type' => 'array',
                'default' => [
                    [
                        'title' => 'iTero Scanner',
                        'text' => 'This digital alternative to traditional orthodontic impressions captures 3D scans of your teeth and bite, allowing us to see your dental structure.',
                    ],
                    [
                        'title' => 'i-CAT 3D Digital Imaging Scanner',
                        'text' => 'This system uses cone beam computed tomography to create 3D images of teeth, roots, TMJs, airways, and sinuses without distortion or magnification.',
                    ],
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $cards = array_values(array_filter(
            is_array($a['cards']) ? $a['cards'] : [],
            fn ($c) => is_array($c) && (($c['title'] ?? '') !== '' || ($c['text'] ?? '') !== ''),
        ));

        return view('blocks.content-with-icon-list', [
            'title' => $a['title'],
            'content' => $a['content'],
            'buttonText' => $a['buttonText'],
            'buttonUrl' => Branding::href((string) $a['buttonUrl']),
            'cards' => array_map(fn ($c) => array_merge(['title' => '', 'text' => ''], $c), $cards),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
