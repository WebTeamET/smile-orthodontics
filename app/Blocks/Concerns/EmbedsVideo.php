<?php

namespace App\Blocks\Concerns;

/**
 * Click-to-play video on a block's photo (resources/js/video-embed.js): the photo shows with a play
 * button, and the player only loads once it's pressed (no YouTube requests or cookies before that).
 */
trait EmbedsVideo
{
    /**
     * @return array{type: 'youtube'|'file', src: string}|null null when the link isn't usable
     */
    protected static function videoEmbed(string $url): ?array
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // youtu.be/ID, youtube.com/watch?v=ID, /embed/ID, /shorts/ID
        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([\w-]{11})~', $url, $m)) {
            return [
                'type' => 'youtube',
                // playsinline: iPhone plays it in the page; rel=0: suggestions from the same channel only.
                'src' => 'https://www.youtube-nocookie.com/embed/'.$m[1].'?autoplay=1&playsinline=1&rel=0',
            ];
        }

        $src = esc_url_raw($url);

        return $src && preg_match('~\.(mp4|webm|mov)(\?|$)~i', $src) ? ['type' => 'file', 'src' => $src] : null;
    }
}
