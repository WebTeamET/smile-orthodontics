<?php

namespace App\Blocks;

/**
 * radicle/hero: homepage hero. Two modes (Figma: "Video 1" and "Slider with Custom Graphics"):
 *  - video  (default): poster image + background video, one title/subtitle/button
 *  - slider: fading slides, each with its own image/title/subtitle/button
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class Hero
{
    /** Option written by `wp acorn smile:seed` with the media-library IDs of the Figma images. */
    public const SEED_OPTION = 'smile_seed_media';

    public static function attributes(): array
    {
        return [
            'mode' => ['type' => 'string', 'default' => 'video', 'enum' => ['video', 'slider']],

            // Video mode
            'title' => ['type' => 'string', 'default' => 'Your Local Barrington & Portsmouth, RI Orthodontist'],
            'subtitle' => [
                'type' => 'string',
                'default' => 'Dr. smile is a graduate of the University of Maryland and a board-certified diplomate of the American Board of Orthodontics.',
            ],
            'buttonText' => ['type' => 'string', 'default' => 'What Is Board Certified'],
            'buttonUrl' => ['type' => 'string', 'default' => '/what-is-board-certified/'],
            'videoId' => [
                'type' => 'number',
                'default' => (int) (((array) get_option(self::SEED_OPTION, []))['hero_video'] ?? 0),
            ],
            'videoUrl' => ['type' => 'string', 'default' => ''],
            'posterId' => [
                'type' => 'number',
                'default' => (int) (((array) get_option(self::SEED_OPTION, []))['hero_poster'] ?? 0),
            ],

            // Slider mode
            'slides' => ['type' => 'array', 'default' => self::defaultSlides()],
            'autoplaySeconds' => ['type' => 'number', 'default' => 4],

            // Both: dark overlay over the photo/video, in % (Figma: 55)
            'overlay' => ['type' => 'number', 'default' => 55],
        ];
    }

    /** The three Figma slides. Images come from the media library (seeded), not theme files. */
    public static function defaultSlides(): array
    {
        $media = get_option(self::SEED_OPTION, []);

        return [
            [
                'imageId' => (int) ($media['hero_slide_1'] ?? 0),
                'title' => 'Invisalign is the Clear Way to Straighten Teeth Without Braces',
                // <br>: Figma line break (falls at the end of line 1 on desktop too).
                'subtitle' => 'Aligners are removable and virtually invisible, which<br>means you can straighten your teeth with little change in your day-to-day activities.',
                'buttonText' => 'Learn About Invisalign',
                'buttonUrl' => '/treatments/invisalign/',
                'mobileFocus' => 67, // Figma mobile crop
            ],
            [
                'imageId' => (int) ($media['hero_slide_2'] ?? 0),
                'title' => 'What Makes Us Unique',
                'subtitle' => 'From our excellent qualifications to our state-of-the-art technology, smile Orthodontics continually sets itself apart from the rest. See why our practice is the right choice for you!',
                'buttonText' => 'About Us',
                'buttonUrl' => '/about-us/',
            ],
            [
                'imageId' => (int) ($media['hero_slide_3'] ?? 0),
                // Non-breaking space keeps "Orthodontist Offices" together, as in Figma mobile.
                'title' => "Our Premier Barrington, Portsmouth, and Bristol, RI Orthodontist\u{00A0}Offices",
                'subtitle' => 'When you become a patient of smile Orthodontics, you should have high expectations.',
                'buttonText' => 'What To Expect',
                'buttonUrl' => '/new-patients/what-to-expect/',
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $slides = array_values(array_filter(
            is_array($a['slides']) ? $a['slides'] : [],
            fn ($s) => is_array($s) && (($s['title'] ?? '') !== '' || ! empty($s['imageId'])),
        ));

        $videoSrc = $a['videoId'] ? wp_get_attachment_url((int) $a['videoId']) : esc_url_raw($a['videoUrl']);

        return view('blocks.hero', [
            'mode' => $a['mode'] === 'slider' && $slides ? 'slider' : 'video',
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'buttonText' => $a['buttonText'],
            'buttonUrl' => \App\Branding\Branding::href((string) $a['buttonUrl']),
            'videoSrc' => $videoSrc ?: '',
            'videoType' => $a['videoId'] ? get_post_mime_type((int) $a['videoId']) : 'video/mp4',
            'posterId' => (int) $a['posterId'],
            'slides' => array_map(fn ($s) => array_merge([
                'imageId' => 0,
                'title' => '',
                'subtitle' => '',
                'buttonText' => '',
                'buttonUrl' => '',
                'mobileFocus' => 50,
            ], $s), $slides),
            'autoplayMs' => max(2, min(15, (int) $a['autoplaySeconds'])) * 1000,
            'overlay' => max(0, min(90, (int) $a['overlay'])) / 100,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
