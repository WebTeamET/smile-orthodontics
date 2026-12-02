<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasListItems;
use App\Blocks\Concerns\RendersContactForm;
use App\Branding\Branding;

/**
 * radicle/common-content: full-width band with a faint texture, a title, paragraphs and an
 * optional Contact Form 7 form (Figma: Community Involvement "Section 2" — blue, left — and
 * "Section 3" — snow, centred column with the funding form).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class CommonContent
{
    use HasListItems, RendersContactForm;

    public const FORM_POST_TYPE = 'wpcf7_contact_form';

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            // blue = Blue 1 band, light text, texture at 30% (Section 2);
            // snow = Snow band, dark text, texture at 55% (Section 3);
            // white = plain white band, dark text, no texture (Traditional Braces "Section 6").
            'background' => ['type' => 'string', 'default' => 'blue', 'enum' => ['blue', 'snow', 'white']],
            // left = full content width, title left;
            // center = 1000px column, only the title centred, paragraphs stay left-aligned (Figma).
            // column = 1000px column like center, but the title stays left (Carriere / TADs "How…").
            'layout' => ['type' => 'string', 'default' => 'left', 'enum' => ['left', 'center', 'column']],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['faq_bg'] ?? 0)],
            // Texture strength in %; 0 = the background's default (blue 30, snow 55).
            // The polygon texture on the Treatments pages uses 77.
            'textureOpacity' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. normal = draw the texture as is instead of multiplying it over
            // the band (a texture with the band colour already baked in, e.g. Contact Us texture_contact_blue).
            'textureBlend' => ['type' => 'string', 'default' => 'multiply', 'enum' => ['multiply', 'normal']],
            // Not in smileorthodontics.com. Tile width in px: repeat the texture at that size instead of
            // stretching one copy over the band (Figma "Tile" fills; Technology hexagon texture: 819). 0 = stretch.
            'textureTile' => ['type' => 'number', 'default' => 0],
            'title' => ['type' => 'string', 'default' => 'Who Is Eligible For Financial Support?'],
            // Optional uppercase subtitle with the Blue 3 bar, 10px under the title
            // (3D Printing Technology "Better visualization. More personalized treatment.").
            'subtitle' => ['type' => 'string', 'default' => ''],
            // Paragraphs are separated by an empty line (two <br>), as in the other blocks.
            'content' => [
                'type' => 'string',
                'default' => 'At the orthodontist of Dr. Jordan smile, we want to support educational-based organizations in the towns of Barrington, Bristol, Warren, Portsmouth, and Middletown. If your organization fits that criteria, we will gladly consider your request. While it is our intention to support those charities that fit our criteria first, other organizations will be considered on a “case-by-case” basis.',
            ],
            // Bulleted list 55px under the text (Ceramic Braces "Advantages Of Ceramic Braces").
            'listItems' => self::listItemsAttribute(),
            // Not in smileorthodontics.com. Optional intro line above the list (Figma "list with title"):
            // 28px under the text, the list 20px under it with items 10px apart (Carriere Motion "The
            // Carriere Motion Appliance may help:" 2:16280, TADs 2:17147, Forsus 2:19156). Shown with a list only.
            'listTitle' => ['type' => 'string', 'default' => ''],
            // number = "1." "2." … in Blue 3, 40px under the text, items 10px apart
            // (iTero Scanner "How We Use iTero Scanner" 2:19747).
            'listStyle' => ['type' => 'string', 'default' => 'bullet', 'enum' => ['bullet', 'number']],
            // Further title + paragraphs groups, 40px apart, same style as the first
            // (Ceramic Braces "What To Expect With Ceramic Braces" / "… With Invisalign").
            'moreSections' => ['type' => 'array', 'default' => []],
            // small = 24px Open Sans subheadings (H3) for those groups instead of section titles
            // (iTero Scanner "A Better Impression Experience").
            'moreTitleSize' => ['type' => 'string', 'default' => 'large', 'enum' => ['large', 'small']],
            // Contact Form 7 form post ID; 0 = no form.
            'formId' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. Row of buttons under the text, 40px below it ({text, url});
            // white on the Blue band, Blue 1 otherwise (Contact Us "Our Offices: Maps And Directions").
            'buttons' => ['type' => 'array', 'default' => []],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $form = self::contactForm((int) $a['formId']);

        return view('blocks.common-content', [
            'background' => in_array($a['background'], ['snow', 'white'], true) ? $a['background'] : 'blue',
            'layout' => in_array($a['layout'], ['center', 'column'], true) ? $a['layout'] : 'left',
            // No texture on the plain white band.
            'bgImageId' => $a['background'] === 'white' ? 0 : (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'textureBlend' => $a['textureBlend'] === 'normal' ? 'normal' : 'multiply',
            'textureTile' => max(0, min(2000, (int) $a['textureTile'])),
            'title' => $a['title'],
            'subtitle' => (string) $a['subtitle'],
            'content' => $a['content'],
            'form' => $form,
            'buttons' => array_values(array_filter(
                array_map(
                    function ($b) {
                        $b = array_merge(['text' => '', 'url' => ''], is_array($b) ? $b : []);
                        $b['url'] = Branding::href((string) $b['url']);

                        return $b;
                    },
                    is_array($a['buttons']) ? $a['buttons'] : [],
                ),
                fn ($b) => $b['text'] !== '' && $b['url'] !== '',
            )),
            'listItems' => self::listItems($a['listItems']),
            'listTitle' => trim((string) $a['listTitle']),
            'listStyle' => $a['listStyle'] === 'number' ? 'number' : 'bullet',
            'moreTitleSize' => $a['moreTitleSize'] === 'small' ? 'small' : 'large',
            'moreSections' => array_values(array_filter(
                array_map(
                    fn ($s) => array_merge(['title' => '', 'content' => ''], is_array($s) ? $s : []),
                    is_array($a['moreSections']) ? $a['moreSections'] : [],
                ),
                fn ($s) => trim(wp_strip_all_tags($s['title'].$s['content'])) !== '',
            )),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
