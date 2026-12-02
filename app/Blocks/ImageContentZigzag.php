<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/image-content-zigzag: texture band with a centred title + intro and a stack of white
 * cards, photo and text side by side, the photo alternating left / right (first one left).
 * Figma: Inner Page - Treatments "Section 3" (2:6313). Below 1024: photo on top of the text.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ImageContentZigzag
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $item = fn (string $key, string $title, string $content, string $url = '') => [
            'imageId' => (int) ($media[$key] ?? 0),
            'title' => $title,
            'content' => $content,
            'buttonText' => $url ? 'Learn More' : '',
            'buttonUrl' => $url,
        ];

        return [
            // Not in smileorthodontics.com: blue = Blue 1 band, Snow title, white intro, Snow cards
            // (Two Phase Treatment "Two-Phase Treatment", Figma 2:31284).
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'white', 'blue']],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_lines'] ?? 0)],
            // Texture strength in %; 0 = default (10). Technology hexagon texture: 20.
            'textureOpacity' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. normal = draw the texture as is instead of multiplying it over the
            // band, for a texture with the band colour baked in (texture_streaks_blue; set strength 100).
            'textureBlend' => ['type' => 'string', 'default' => 'multiply', 'enum' => ['multiply', 'normal']],
            // Not in smileorthodontics.com. Tile width in px: repeat the texture at that size instead of
            // stretching one copy over the band (Figma "Tile" fills; Technology hexagon texture: 819). 0 = stretch.
            'textureTile' => ['type' => 'number', 'default' => 0],
            // Desktop: photos grow to the height of a long text instead of a fixed 400px.
            'tallPhotos' => ['type' => 'boolean', 'default' => false],
            // Not in smileorthodontics.com. Title + intro centred (Treatments) or left at full width
            // (Comprehensive Treatment "What Treatment Options Are Available?", Figma 2:27035).
            'align' => ['type' => 'string', 'default' => 'center', 'enum' => ['center', 'left']],
            // Not in smileorthodontics.com. Photo height on desktop in px; 0 = 400. Comprehensive: 550.
            'photoHeight' => ['type' => 'number', 'default' => 0],
            'title' => ['type' => 'string', 'default' => 'Orthodontic Techniques That Produce Results'],
            'content' => [
                'type' => 'string',
                'default' => 'Board-certified orthodontist, Dr. smile, believes in staying current with the most innovative, <a href="/technology/icat-3d-imaging/">technologically advanced techniques in orthodontics</a>. Combined with our orthodontic treatments, our techniques and experience provide an unparalleled experience to our patients throughout the Portsmouth and Bristol, RI area. Our treatment techniques include:',
            ],
            'items' => [
                'type' => 'array',
                'default' => [
                    $item(
                        'technique_interceptive',
                        'Interceptive Treatment',
                        'Early orthodontic treatment enables us to identify problems early and treat them before they become serious problems. This may involve two-phase treatment for our younger patients in need of orthodontic assistance as soon as possible.',
                        '/two-phase-treatment/',
                    ),
                    $item(
                        'technique_adult',
                        'Adult Orthodontic Treatment',
                        'Adult braces are becoming more and more popular as the treatments are becoming more discrete. Your <a href="/contact-us/portsmouth-office/">Portsmouth orthodontist</a> would be happy to discuss adult braces and treatment options for you.',
                        '/adult-orthodontics/',
                    ),
                    $item(
                        'technique_surgery',
                        'Combined Orthodontic / Oral Surgery Treatments',
                        'Depending on the complexity of your orthodontic problem, oral surgery may be necessary to create a healthy smile for you.',
                    ),
                    $item(
                        'technique_appliance',
                        'Functional Appliance Therapy For Severe Orthodontic Conditions',
                        'We use the latest in <a href="/technology/">orthodontic appliance technology</a> to treat both common and more severe orthodontic conditions. Our staff would be happy to answer any questions you have about our appliance options at your next appointment.',
                    ),
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $items = array_values(array_filter(
            array_map(
                function ($c) {
                    $c = array_merge(
                        ['imageId' => 0, 'title' => '', 'content' => '', 'buttonText' => '', 'buttonUrl' => ''],
                        is_array($c) ? $c : [],
                    );
                    $c['buttonUrl'] = Branding::href((string) $c['buttonUrl']);

                    return $c;
                },
                is_array($a['items']) ? $a['items'] : [],
            ),
            fn ($c) => $c['title'] !== '' || $c['imageId'],
        ));

        return view('blocks.image-content-zigzag', [
            'background' => in_array($a['background'], ['white', 'blue'], true) ? $a['background'] : 'snow',
            'bgImageId' => (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'textureBlend' => $a['textureBlend'] === 'normal' ? 'normal' : 'multiply',
            'textureTile' => max(0, min(2000, (int) $a['textureTile'])),
            'tallPhotos' => (bool) $a['tallPhotos'],
            'align' => $a['align'] === 'left' ? 'left' : 'center',
            'photoHeight' => (int) $a['photoHeight'] ? max(240, min(900, (int) $a['photoHeight'])) : 0,
            'title' => $a['title'],
            'content' => $a['content'],
            'items' => $items,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
