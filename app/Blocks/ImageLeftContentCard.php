<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasListItems;
use App\Branding\Branding;

/**
 * radicle/image-left-content-card: a white card on a blue band, photo filling the left half,
 * title + paragraphs + button on the right (Figma: homepage "Section 4", Personalized Care).
 * Stacks (photo on top) below 1024px.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class ImageLeftContentCard
{
    use HasListItems;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Personalized Orthodontic Care for Every Smile'],
            'content' => [
                'type' => 'string',
                // Paragraphs are separated by an empty line (two <br>), as in Figma.
                'default' => 'At smile Orthodontics, we believe every patient deserves a dazzling smile and results that will last a lifetime. Dr. Jordan smile is a Board Certified Orthodontist serving Barrington, Portsmouth, Bristol, and the surrounding Rhode Island communities with state-of-the-art orthodontic care for patients of all ages.<br><br>What sets us apart? Our commitment to staying on the cutting edge of orthodontic technology — from the iTero digital scanner that eliminates messy impressions to the i-CAT 3D imaging system that ensures the most accurate diagnosis possible. Combined with our friendly staff and welcoming environment, we deliver quality results and shorter treatment times for every patient.',
            ],
            'buttonText' => ['type' => 'string', 'default' => 'About Us'],
            'buttonUrl' => ['type' => 'string', 'default' => '/about-us/'],
            'imageId' => ['type' => 'number', 'default' => (int) ($media['personalized_care'] ?? 0)],
            // Optional texture blended into the blue band at 77% (Traditional Braces "Section 5"
            // uses the polygon texture). 0 = plain blue, as on the homepage.
            'bgImageId' => ['type' => 'number', 'default' => 0],
            // Texture strength in %; 0 = default (77). Technology "tech" texture: 100.
            'textureOpacity' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. normal = draw the texture as is instead of multiplying it over the
            // band, for a texture with the band colour baked in (Adult Orthodontics: texture_streaks_blue
            // at strength 100).
            'textureBlend' => ['type' => 'string', 'default' => 'multiply', 'enum' => ['multiply', 'normal']],
            // Not in smileorthodontics.com. Photo side in the card (Oral Hygiene "Special Tools": right).
            'imagePosition' => ['type' => 'string', 'default' => 'left', 'enum' => ['left', 'right']],
            // Not in smileorthodontics.com. Bulleted list under the text ("<strong>Label:</strong> text").
            'listItems' => self::listItemsAttribute(),
            // Not in smileorthodontics.com. Photo width on desktop, % of the card; 0 = half.
            // Comprehensive Treatment "Schedule Your Consultation": 36 (Figma 474 of 1312).
            'imageWidth' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. More buttons after the first [{text, url}], in one row
            // (Comprehensive Treatment: Barrington / Portsmouth / Swansea Office).
            'moreButtons' => ['type' => 'array', 'default' => []],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.image-left-content-card', [
            'title' => $a['title'],
            'content' => $a['content'],
            'buttonText' => $a['buttonText'],
            'buttonUrl' => Branding::href((string) $a['buttonUrl']),
            'imageId' => (int) $a['imageId'],
            'bgImageId' => (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'textureBlend' => $a['textureBlend'] === 'normal' ? 'normal' : 'multiply',
            'imagePosition' => $a['imagePosition'] === 'right' ? 'right' : 'left',
            'listItems' => self::listItems($a['listItems']),
            'imageWidth' => (int) $a['imageWidth'] ? max(25, min(60, (int) $a['imageWidth'])) : 0,
            'moreButtons' => array_values(array_filter(
                array_map(
                    function ($b) {
                        $b = array_merge(['text' => '', 'url' => ''], is_array($b) ? $b : []);
                        $b['url'] = Branding::href((string) $b['url']);

                        return $b;
                    },
                    is_array($a['moreButtons']) ? $a['moreButtons'] : [],
                ),
                fn ($b) => trim(wp_strip_all_tags($b['text'])) !== '' && $b['url'] !== '',
            )),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
