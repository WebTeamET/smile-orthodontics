<?php

namespace App\Blocks;

/**
 * radicle/video-tour: centred title + text over a video with a poster and a round play button.
 * Tap / click plays it, tap again pauses (resources/js/video-tour.js); it plays inline on iPhone.
 * Snow band with a tiled texture, or white. Figma: Barrington Office "Video tour" (2:23116).
 * Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class VideoTour
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Barrington Office Virtual Tour'],
            'content' => [
                'type' => 'string',
                'default' => 'Our convenient office locations and hours provide our patients multiple options to fit orthodontic appointments into their busy daily lives.',
            ],
            // Media-library video (MP4, H.264 plays everywhere incl. iPhone); videoUrl is used when none is picked.
            'videoId' => ['type' => 'number', 'default' => 0],
            'videoUrl' => ['type' => 'string', 'default' => ''],
            'posterId' => ['type' => 'number', 'default' => (int) ($media['office_barrington_7'] ?? 0)],
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'white']],
            'textureId' => ['type' => 'number', 'default' => (int) ($media['texture_crosshatch'] ?? 0)],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);
        $snow = $a['background'] !== 'white';
        $video = $a['videoId'] ? (string) wp_get_attachment_url((int) $a['videoId']) : '';

        return view('blocks.video-tour', [
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'videoUrl' => $video ?: esc_url_raw(trim((string) $a['videoUrl'])),
            'posterUrl' => $a['posterId'] ? (string) wp_get_attachment_image_url((int) $a['posterId'], 'large') : '',
            // Used when there is no video: the photo is then the band's content (client 2026-12-02: no office videos yet).
            'posterAlt' => $a['posterId'] ? (string) get_post_meta((int) $a['posterId'], '_wp_attachment_image_alt', true) : '',
            'background' => $snow ? 'snow' : 'white',
            'textureUrl' => $snow && $a['textureId'] ? (string) wp_get_attachment_image_url((int) $a['textureId'], 'full') : '',
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
