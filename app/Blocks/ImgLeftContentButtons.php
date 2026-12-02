<?php

namespace App\Blocks;

use App\Blocks\Concerns\EmbedsVideo;
use App\Blocks\Concerns\HasListItems;
use App\Branding\Branding;

/**
 * radicle/img-left-content-buttons: photo on the left, title + paragraph + a row of buttons on
 * the right (Figma: Inner Page - About Us, "Section 2" 2:5720). Stacks (photo on top) below 1024px.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ImgLeftContentButtons
{
    use EmbedsVideo;
    use HasListItems;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $button = fn (string $text, string $url) => ['text' => $text, 'url' => $url];

        return [
            'title' => [
                'type' => 'string',
                'default' => 'View Our Barrington, Swansea, & Portsmouth, RI Orthodontic Practices',
            ],
            'subtitle' => ['type' => 'string', 'default' => ''],
            // Bulleted list under the paragraph (Ceramic Braces intro: Brackets / Archwires / Elastic bands).
            'listItems' => self::listItemsAttribute(),
            // Closing paragraph 28px under the text (e.g. "Sincerely, …" on Meet Our Team).
            'footnote' => ['type' => 'string', 'default' => ''],
            // Optional 24px heading 20px above the footnote, which then reads as its paragraphs
            // (3D Printing Technology intro "Digital Design. Personalized Treatment." 2:19873).
            'subheading' => ['type' => 'string', 'default' => ''],
            // landscape = About Us intro (554 : 678, photo 550 tall);
            // portrait = Meet Dr. smile (50/50, photo 616 : 1010 on a snow backing, text centred);
            // equal = Community Involvement (50/50, photo 600 tall, text centred).
            'imageLayout' => [
                'type' => 'string',
                'default' => 'landscape',
                'enum' => ['landscape', 'portrait', 'equal'],
            ],
            // Equal layout only: photo height on desktop in px (Community Involvement 600, Treatments 440).
            'imageHeight' => ['type' => 'number', 'default' => 600],
            // Not in smileorthodontics.com. Landscape layout only: photo height on desktop in px; 0 = 550.
            // Comprehensive Treatment intro (Figma 2:26948): 800.
            'photoHeight' => ['type' => 'number', 'default' => 0],
            // Desktop only: photo on the right of the text (Traditional Braces "How Modern Metal
            // Braces Work"). Below 1024px the photo always sits above the text.
            'imagePosition' => ['type' => 'string', 'default' => 'left', 'enum' => ['left', 'right']],
            // white (default) or snow band with an optional faint texture
            // (Rapid Palatal Expander "What To Expect": Snow + wave texture at 20%).
            // blue = Blue 1 band, light text (Technology "Invisible Braces for Adults and Teens").
            'background' => ['type' => 'string', 'default' => 'white', 'enum' => ['white', 'snow', 'blue']],
            'bgImageId' => ['type' => 'number', 'default' => 0],
            // Texture strength in % (Snow band only).
            'textureOpacity' => ['type' => 'number', 'default' => 20],
            // Not in smileorthodontics.com. Tile width in px: repeat the texture at that size instead of
            // stretching one copy over the band (Figma "Tile" fills; Board Certified: 819). 0 = stretch.
            'textureTile' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. normal = draw the texture as is instead of multiplying it over the
            // band, for a texture with the band colour baked in (Early Treatment for Children blue bands:
            // texture_streaks_blue at strength 100).
            'textureBlend' => ['type' => 'string', 'default' => 'multiply', 'enum' => ['multiply', 'normal']],
            'content' => [
                'type' => 'string',
                'default' => 'Thank you for choosing Dr. Jordan smile as your local Barrington and Portsmouth, RI orthodontist. At smile Orthodontics we believe that every patient deserves quality-individualized treatment in a friendly, welcoming environment. The staff at our practice will work hard to accommodate your orthodontic needs each time you visit our offices. Take a tour of our two Rhode Island orthodontic offices below and feel free to contact us with any questions you may have!',
            ],
            'imageId' => ['type' => 'number', 'default' => (int) ($media['about_intro'] ?? 0)],
            // Not in smileorthodontics.com. YouTube link or video file: the photo gets a play button and the
            // video plays in its place (Oral Hygiene intro). Empty = just the photo.
            'videoUrl' => ['type' => 'string', 'default' => ''],
            'buttons' => [
                'type' => 'array',
                'default' => [
                    $button('Barrington Office', '/contact-us/barrington-office/'),
                    $button('Portsmouth Office', '/contact-us/portsmouth-office/'),
                    $button('Swansea Office', '/contact-us/swansea-office/'),
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $buttons = array_values(array_filter(
            array_map(
                function ($b) {
                    $b = array_merge(['text' => '', 'url' => ''], is_array($b) ? $b : []);
                    $b['url'] = Branding::href((string) $b['url']);

                    return $b;
                },
                is_array($a['buttons']) ? $a['buttons'] : [],
            ),
            fn ($b) => $b['text'] !== '' && $b['url'] !== '',
        ));

        return view('blocks.img-left-content-buttons', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'footnote' => $a['footnote'],
            'subheading' => (string) $a['subheading'],
            'listItems' => self::listItems($a['listItems']),
            'imageLayout' => in_array($a['imageLayout'], ['portrait', 'equal'], true) ? $a['imageLayout'] : 'landscape',
            'content' => $a['content'],
            'imageHeight' => max(200, min(900, (int) $a['imageHeight'])),
            'photoHeight' => (int) $a['photoHeight'] ? max(300, min(1000, (int) $a['photoHeight'])) : 0,
            'imagePosition' => $a['imagePosition'] === 'right' ? 'right' : 'left',
            'background' => in_array($a['background'], ['snow', 'blue'], true) ? $a['background'] : 'white',
            // Texture only on the Snow band.
            'bgImageId' => $a['background'] !== 'white' ? (int) $a['bgImageId'] : 0,
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'textureTile' => max(0, min(2000, (int) $a['textureTile'])),
            'textureBlend' => $a['textureBlend'] === 'normal' ? 'normal' : 'multiply',
            'imageId' => (int) $a['imageId'],
            'video' => self::videoEmbed((string) $a['videoUrl']),
            'buttons' => $buttons,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
