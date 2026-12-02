<?php

namespace App\Support;

/**
 * A tiny (32px wide) JPEG copy of a Media Library image as a data URI, drawn blurred behind a
 * banner photo while the photo downloads (client QA 2026-11-30: "grey image before image is loaded
 * on opening page"). About 1 KB inside the HTML: no extra request, no JS, and Chrome leaves such
 * low-detail images out of LCP, so the real photo still counts.
 *
 * Made once per image (GD / Imagick through WordPress's image editor) and kept in the attachment's
 * `_smile_placeholder` meta with the file's modified time, so a file replaced in place gets a new one.
 */
class ImagePlaceholder
{
    private const META = '_smile_placeholder';

    private const WIDTH = 32;

    /** Data URI, or '' when the image can't be read (the banner then shows its grey as before). */
    public static function uri(int $id): string
    {
        $file = $id ? get_attached_file($id) : false;
        $time = $file ? @filemtime($file) : false;
        if (! $time) {
            return '';
        }

        $saved = get_post_meta($id, self::META, true);
        if (is_array($saved) && ($saved['time'] ?? 0) === $time) {
            return (string) ($saved['uri'] ?? '');
        }

        $uri = self::make($file);
        update_post_meta($id, self::META, ['time' => $time, 'uri' => $uri]);

        return $uri;
    }

    private static function make(string $file): string
    {
        $editor = wp_get_image_editor($file);
        if (is_wp_error($editor)) {
            return '';
        }

        $size = $editor->get_size();
        $height = max(1, (int) round(self::WIDTH * $size['height'] / max(1, $size['width'])));
        $editor->set_quality(60);
        if (is_wp_error($editor->resize(self::WIDTH, $height, false))) {
            return '';
        }

        // wp_tempnam() lives in wp-admin, so PHP's own temp file (plus the .jpg the editor needs).
        $base = tempnam(get_temp_dir(), 'smile-placeholder');
        if (! $base) {
            return '';
        }
        $saved = $editor->save($base.'.jpg', 'image/jpeg');
        $data = is_wp_error($saved) ? false : @file_get_contents($saved['path']);
        @unlink($base);
        @unlink($base.'.jpg');
        if (! is_wp_error($saved)) {
            @unlink($saved['path']);
        }

        return $data ? 'data:image/jpeg;base64,'.base64_encode($data) : '';
    }
}
