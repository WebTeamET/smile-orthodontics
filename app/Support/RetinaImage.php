<?php

namespace App\Support;

/**
 * Hand-made high-density copies of a Media Library image, saved next to its file in the uploads
 * folder as `{name}@2x.{ext}` / `{name}@3x.{ext}` (plain files, not Media Library items). Used for
 * the Branding logo: `logo.png` (141 × 80) + `logo@2x.png` (see app/filters.php and the login
 * screen in app/setup.php).
 */
class RetinaImage
{
    /**
     * @return array<string, string> density ("2x", "3x") => URL with ?v=<file time>; empty without copies
     */
    public static function copies(int $id): array
    {
        $file = $id ? get_attached_file($id) : false;
        $url = $id ? wp_get_attachment_url($id) : false;
        if (! $file || ! $url) {
            return [];
        }

        $copies = [];
        foreach (['2x', '3x'] as $density) {
            $copy = preg_replace('/(\.\w+)$/', "@{$density}$1", $file);
            if (is_file($copy)) {
                $copies[$density] = add_query_arg('v', filemtime($copy), preg_replace('/(\.\w+)$/', "@{$density}$1", $url));
            }
        }

        return $copies;
    }
}
