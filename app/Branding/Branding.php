<?php

namespace App\Branding;

/**
 * Site-wide header/footer content managed in Appearance → Branding.
 *
 * Everything is stored in one option (`smile_branding`). Defaults are the Figma
 * copy, so a fresh install matches the design before anything is edited.
 * Image fields store attachment IDs (media library), never theme files.
 */
class Branding
{
    public const OPTION = 'smile_branding';

    public const SOCIAL_NETWORKS = [
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'x' => 'X (Twitter)',
        'youtube' => 'YouTube',
    ];

    /**
     * Admin cards and the keys each one saves. Every card saves on its own over AJAX
     * (BrandingServiceProvider), so keys that belong to other cards keep their stored values.
     */
    public const SECTIONS = [
        'logo' => ['logo_id'],
        'header' => [
            'notice_enabled',
            'announcements',
            'referral_text',
            'referral_url',
            'cta_text',
            'cta_url',
            'appointment_form_id',
            'appointment_title',
            'appointment_text',
            'search_placeholder',
        ],
        'trust' => ['trust_title', 'trust_logos'],
        'instagram' => ['instagram_title', 'instagram_url', 'instagram_images', 'instagram_shortcode'],
        'offices' => ['offices'],
        'bottom' => ['copyright_text', 'credit_text', 'credit_url', 'social'],
        'blog' => ['blog_banner_id', 'blog_category_banner_id', 'blog_author_banner_id', 'search_banner_id', 'blog_card_image_id'],
        'error' => ['error_image_id', 'error_title', 'error_subtitle', 'error_text', 'error_button_text', 'error_button_url'],
        'header_script' => ['header_script'],
        'body_script' => ['body_script'],
        'footer_script' => ['footer_script'],
    ];

    /** Raw-HTML code fields and the hook that prints each one on every page. Saving them requires `unfiltered_html`. */
    public const SCRIPT_HOOKS = [
        'header_script' => 'wp_head',
        'body_script' => 'wp_body_open',
        'footer_script' => 'wp_footer',
    ];

    /** Per-request cache so header + footer don't re-read and re-merge the option. */
    private static ?array $cache = null;

    public static function defaults(): array
    {
        return [
            'logo_id' => 0,

            // Header
            'notice_enabled' => true,
            // Rotating notice bar (vertical slider when there is more than one). Figma: three notices.
            'announcements' => [
                'This is the first example of a sitewide notice.',
                'This is the second example of a sitewide notice.',
                'This is the third example of a sitewide notice.',
            ],
            'referral_text' => 'Doctor Referral',
            'referral_url' => '/new-patients/doctor-referral-form/',
            'cta_text' => 'Request An Appointment',
            'cta_url' => '/new-patients/appointments/',
            // Not in smileorthodontics.com: the main button opens this Contact Form 7 form in a popup,
            // like the old live site's "Consultation Request" modal. 0 = no popup, the button follows cta_url.
            'appointment_form_id' => 0,
            'appointment_title' => 'Consultation Request',
            'appointment_text' => 'Thank you for choosing Dr. Jordan smile as your local Barrington, Portsmouth, Bristol, Middletown, RI and Swansea, MA orthodontist. At smile Orthodontics, we work hard to accommodate your schedule and make an appointment that works best for you. If you are interested in scheduling a consultation for our clear braces, Invisalign, Invisalign Teen treatment and more please fill out the form below. Once you submit our form, a member of our Barrington and Portsmouth orthodontics staff will contact you as soon as possible.',
            'search_placeholder' => 'Search',

            // Footer: trust logos band
            'trust_title' => "Why Our\nPatients Love Us", // line break = desktop break (Figma)
            'trust_logos' => [], // [{id, url, mobile_h}]

            // Footer: Instagram band
            'instagram_title' => 'Follow @smileOrthodontics',
            'instagram_url' => 'https://www.instagram.com/smileorthodontics/',
            'instagram_images' => [], // [attachment id, …]
            'instagram_shortcode' => '', // e.g. a feed plugin shortcode; replaces the images when set

            // Footer: offices. `map_url` (not in smileorthodontics.com) is where the address links to;
            // empty = a Google Maps search for the address (see mapHref()).
            'offices' => [
                [
                    'name' => 'Barrington Office',
                    'address' => '147 County Rd. Barrington, RI 02806',
                    'url' => '/contact-us/barrington-office/',
                ],
                [
                    'name' => 'Portsmouth Office',
                    'address' => '31 King Charles Dr. Portsmouth, RI 02871',
                    'url' => '/contact-us/portsmouth-office/',
                ],
                [
                    'name' => 'Swansea Office',
                    'address' => '2200 GAR Highway Swansea, MA 02806',
                    'url' => '/contact-us/swansea-office/',
                ],
            ],

            // Footer: bottom bar
            'copyright_text' => 'smile Orthodontics',
            'credit_text' => '// encircletechnologies',
            'credit_url' => '',
            'social' => [
                'instagram' => 'https://www.instagram.com/smileorthodontics/',
                // Placeholders (platform home pages) so all four Figma icons show;
                // replace with the practice's profile URLs in Appearance → Branding.
                'facebook' => 'https://www.facebook.com/',
                'x' => 'https://x.com/',
                'youtube' => 'https://www.youtube.com/',
            ],

            // Blog (not in smileorthodontics.com): banner photos of the blog listings (index.blade.php) and the
            // search results (search.blade.php), and the photo for cards whose post has none. 0 = use the
            // Blog page photo / the logo on Blue 1. `wp acorn smile:seed` fills the Blog page and search
            // photos with the Figma ones (inner_banner_blog, inner_banner_search).
            'blog_banner_id' => 0,
            'blog_category_banner_id' => 0,
            'blog_author_banner_id' => 0,
            'search_banner_id' => 0,
            'blog_card_image_id' => 0,

            // 404 page (not in smileorthodontics.com; Figma "Mockups - 404 Error" 2:33908, 404.blade.php).
            // The photo is filled with the Figma one by `wp acorn smile:seed` (error_404); 0 = no photo.
            // The text is optional (hidden in Figma); an empty button text hides the button.
            'error_image_id' => 0,
            'error_title' => '404 Error',
            'error_subtitle' => 'Page Not Found',
            'error_text' => '',
            'error_button_text' => 'Home',
            'error_button_url' => '/',

            // Code snippets (analytics, tag manager, pixels), printed as-is via SCRIPT_HOOKS.
            'header_script' => '',
            'body_script' => '',
            'footer_script' => '',
        ];
    }

    public static function get(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $saved = get_option(self::OPTION, []);
        $saved = is_array($saved) ? $saved : [];

        // Saved values win; unknown keys are dropped; nested arrays fall back per key.
        $data = array_merge(self::defaults(), array_intersect_key($saved, self::defaults()));
        $data['social'] = array_merge(self::defaults()['social'], (array) ($data['social'] ?? []));
        if (! empty($saved['notice_text']) && ! array_key_exists('announcements', $saved)) {
            $data['announcements'] = [$saved['notice_text']]; // value saved before the slider existed
        }

        return self::$cache = $data;
    }

    /**
     * Turn a stored URL into an href. Site-relative paths ("/about-us/") are
     * stored as-is so they survive domain moves, and resolved here.
     */
    public static function href(string $url): string
    {
        if ($url === '') {
            return '';
        }

        return str_starts_with($url, '/') && ! str_starts_with($url, '//') ? home_url($url) : $url;
    }

    /**
     * Map link for a footer office address. Uses the office's own map link when set,
     * otherwise a Google Maps search for the address. Not in smileorthodontics.com.
     * Rows saved before `map_url` existed don't have the key, hence the `??`.
     */
    public static function mapHref(array $office): string
    {
        $url = trim((string) ($office['map_url'] ?? ''));
        if ($url !== '') {
            return $url;
        }

        $address = trim((string) ($office['address'] ?? ''));

        return $address === '' ? '' : 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address);
    }

    /**
     * <img> for a media-library attachment. Uploaded SVGs are only ever rendered
     * through <img> (never inlined), so any script inside them cannot run.
     */
    public static function image(int $id, string $size = 'full', array $attr = []): string
    {
        return $id ? wp_get_attachment_image($id, $size, false, $attr) : '';
    }

    public static function flush(): void
    {
        self::$cache = null;
    }

    /**
     * Save one admin card: sanitize its fields and keep every other key as stored.
     * `$input` must already be unslashed. Stored values are never unslashed a second time,
     * so backslashes in script code survive saves from other cards.
     */
    public static function saveSection(string $section, array $input): void
    {
        $keys = self::SECTIONS[$section];
        // A key missing from the post is an unchecked checkbox. Repeaters always post an empty sentinel.
        $fields = array_combine($keys, array_map(static fn (string $key) => $input[$key] ?? '', $keys));

        // Wrapped in parentheses for PHP 8.2; smileorthodontics.com (PHP 8.4) omits them.
        update_option(
            self::OPTION,
            (new BrandingSanitizer(array_replace(self::get(), $fields), self::defaults()))->sanitize(),
        );
        self::flush();
    }
}
