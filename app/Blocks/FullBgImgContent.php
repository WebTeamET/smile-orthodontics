<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasListItems;
use App\Blocks\Concerns\RendersContactForm;
use App\Branding\Branding;

/**
 * radicle/full-bg-img-content: full-width section with a faded background photo, a blue bar,
 * title, paragraphs and a button (Figma: homepage "Section 5", Visit smile Orthodontics Today).
 * Desktop: photo on the right, fading to white on the left. Mobile: optional portrait photo
 * at the bottom, fading to white at the top (Figma rotates the same photo).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class FullBgImgContent
{
    use HasListItems, RendersContactForm;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Visit smile Orthodontics Today'],
            // Optional line under the title (About Us outro: "Located In …").
            'subtitle' => ['type' => 'string', 'default' => ''],
            // Blue bar above the title (homepage: on; About Us outro: off).
            'showBar' => ['type' => 'boolean', 'default' => true],
            // faded = photo at 55% behind a white fade (homepage);
            // photo = full photo on the right 43.8%, white fade from the left (About Us outro).
            'imageStyle' => ['type' => 'string', 'default' => 'faded', 'enum' => ['faded', 'photo']],
            // white (default) or snow band; the fade over the photo uses the same colour
            // (Forsus "A Powerful Addition…" outro).
            'background' => ['type' => 'string', 'default' => 'white', 'enum' => ['white', 'snow']],
            'content' => [
                'type' => 'string',
                // Paragraphs are separated by an empty line (two <br>), as in Figma.
                'default' => 'At smile Orthodontics, we believe in providing our patients with a variety of treatment options to choose from, to ensure they are satisfied with their results. The doctor and staff at smile Orthodontics appreciate you choosing us for all of your Barrington, Portsmouth, Warren and Bristol, RI orthodontic care. We proudly serve a number of surrounding areas including Tiverton, Middletown, Riverside, Providence, RI, and Swansea, MA.<br><br>To make an appointment at one of our two locations please contact us and one of our team members would be happy to assist you. We look forward to seeing you soon!',
            ],
            // Bulleted list under the paragraph (Phase 1 Space Maintainer "Cleaning…" outro).
            'listItems' => self::listItemsAttribute(),
            // Optional Contact Form 7 form under the text (Appointments "Request A Consultation").
            // Not in smileorthodontics.com.
            'formId' => ['type' => 'number', 'default' => 0],
            'buttonText' => ['type' => 'string', 'default' => 'Contact Us'],
            'buttonUrl' => ['type' => 'string', 'default' => '/contact-us/'],
            // Not in smileorthodontics.com. More buttons after the first [{text, url}], in one row
            // (Ortho Emergency outro: Barrington / Portsmouth / Swansea Office).
            'moreButtons' => ['type' => 'array', 'default' => []],
            'imageId' => ['type' => 'number', 'default' => (int) ($media['visit_bg'] ?? 0)],
            // Optional portrait version for phones; falls back to the desktop photo.
            'mobileImageId' => ['type' => 'number', 'default' => (int) ($media['visit_bg_mobile'] ?? 0)],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.full-bg-img-content', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'showBar' => (bool) $a['showBar'],
            'imageStyle' => $a['imageStyle'] === 'photo' ? 'photo' : 'faded',
            'background' => $a['background'] === 'snow' ? 'snow' : 'white',
            'content' => $a['content'],
            'listItems' => self::listItems($a['listItems']),
            'form' => self::contactForm((int) $a['formId']),
            'buttonText' => $a['buttonText'],
            'buttonUrl' => Branding::href((string) $a['buttonUrl']),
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
            'imageId' => (int) $a['imageId'],
            'mobileImageId' => (int) $a['mobileImageId'],
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
