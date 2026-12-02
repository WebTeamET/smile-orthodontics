<?php

namespace App\Blocks;

use App\Blocks\Concerns\EmbedsVideo;

/**
 * radicle/tab-with-video-slider: textured Blue 1 band with a centred title + intro, a row of pill
 * tabs (one per video) and a looping video slider: the current video large in the middle with two
 * smaller, darker ones on each side, its title + text under it, and round prev / next arrows.
 * Tabs, arrows, swiping and clicking a side video all change the current one; a video plays in
 * place (YouTube from youtube-nocookie.com, loaded only on click). resources/js/video-slider.js.
 * Figma: Current Patients - Patient Care Videos "Section 2" (2:29776). Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class TabWithVideoSlider
{
    use EmbedsVideo;

    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        // The old site's videos (smileorthodontics.com/current-patients/patient-care-videos/).
        $video = fn (string $title, string $content, string $youtubeId, string $key) => [
            'title' => $title,
            'content' => $content,
            'url' => 'https://www.youtube.com/watch?v='.$youtubeId,
            'posterId' => (int) ($media[$key] ?? 0),
        ];

        return [
            'title' => ['type' => 'string', 'default' => 'Helpful Tips From Your Bristol, Barrington &amp; Portsmouth, RI Orthodontists'],
            'content' => [
                'type' => 'string',
                'default' => 'The following videos will provide you with suggestions and hints to handle common problems that may arise during your orthodontic treatment. Contact us if your situation requires more immediate attention, or to make a follow up appointment for broken or readjusted appliances.',
            ],
            // Texture multiplied over the Blue 1 band at 100% (Figma: dark hex with a Blue 1 colour blend).
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_hex_blue'] ?? 0)],
            // {title, content, url (YouTube link or .mp4), posterId}; the tab label is the title.
            'videos' => [
                'type' => 'array',
                'default' => [
                    $video(
                        'Lip Bumper',
                        'Inserting and removing the plastic lip bumper can seem tricky, but with a little practice you will be able to move it quite easily! Watch the video below to learn.',
                        'HsP2Hu-6r_4',
                        'patient_video_lip_bumper',
                    ),
                    $video(
                        'Poking Ligature',
                        'A loose ligature wire can be an annoying nuisance for your mouth! Check out these simple fixes for this common orthodontic treatment problem in the video below.',
                        'KOAbg5NuWjI',
                        'patient_video_poking_ligature',
                    ),
                    $video(
                        'Loose Brace',
                        'From time to time, a band or brace may detach from your teeth. You should call for an appointment as soon as possible, but this should not cause problems in the short term.',
                        'be8q_Bfu7tg',
                        'patient_video_loose_brace',
                    ),
                    $video(
                        'Long Wire',
                        'If the wire extends far enough beyond the rear brackets to cause discomfort, follow these steps presented in the video below to provide relief until your next appointment.',
                        'kZ10L0EM3HU',
                        'patient_video_long_wire',
                    ),
                    $video(
                        'Palate Expander',
                        'A simple way to adjust the palate expander… It’s easier than it looks, we promise!',
                        't6Fst5jvzW0',
                        'patient_video_palate_expander',
                    ),
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        // A video needs a title (it is the tab label). Without a usable link it still shows its
        // poster and text, just without a play button.
        $videos = array_values(array_filter(
            array_map(function ($v) {
                $v = array_merge(['title' => '', 'content' => '', 'url' => '', 'posterId' => 0], is_array($v) ? $v : []);

                return [
                    'title' => (string) $v['title'],
                    'label' => trim(wp_strip_all_tags((string) $v['title'])),
                    'content' => (string) $v['content'],
                    'embed' => self::videoEmbed((string) $v['url']),
                    'posterId' => (int) $v['posterId'],
                ];
            }, is_array($a['videos']) ? $a['videos'] : []),
            fn ($v) => $v['label'] !== '',
        ));

        $count = count($videos);

        return view('blocks.tab-with-video-slider', [
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'bgImageId' => (int) $a['bgImageId'],
            'videos' => $videos,
            // Starting place of each video around the first one (0 = current, ±1 / ±2 = sides), the
            // same sums video-slider.js does, so the slider looks right before the script runs.
            'positions' => array_map(fn ($i) => self::position($i, $count), array_keys($videos)),
            'className' => $a['className'] ?? '',
        ])->render();
    }

    /** Shortest looped distance from the first video: 0, 1, -1, 2, -2… (ties go right). */
    private static function position(int $index, int $count): int
    {
        return $index > intdiv($count, 2) ? $index - $count : $index;
    }
}
