<?php

namespace App\Support;

use App\PostTypes\TeamMember;

/**
 * Does the current page start with a banner block (homepage Hero or inner-page banner)? If so
 * the header sits transparently on top of it (Figma); otherwise the header is solid white.
 */
class HeroDetector
{
    /** Blocks the see-through header may sit on. */
    private const BANNER_BLOCKS = ['radicle/hero', 'radicle/inner-banner'];

    private static ?bool $result = null;

    public static function pageStartsWithHero(): bool
    {
        if (self::$result !== null) {
            return self::$result;
        }

        // Team member pages start with the inner banner (single-team_member.blade.php).
        if (is_singular(TeamMember::TYPE)) {
            return self::$result = true;
        }

        // So do the blog listings: the Posts page and the post archives (partials/blog-archive.blade.php).
        if (Blog::isListing()) {
            return self::$result = true;
        }

        $post = is_singular() ? get_queried_object() : null;
        if (! $post instanceof \WP_Post || ! has_blocks($post->post_content)) {
            return self::$result = false;
        }

        foreach (parse_blocks($post->post_content) as $block) {
            if ($block['blockName'] === null) {
                continue; // whitespace between blocks
            }

            return self::$result = in_array($block['blockName'], self::BANNER_BLOCKS, true);
        }

        return self::$result = false;
    }
}
