<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

/**
 * page.blade.php: section page or default template.
 *
 * A page built from the theme's section blocks (any radicle/* block) is printed full width, each block
 * setting its own container. Any other page (classic content, or plain core blocks) uses the default
 * template (Figma "Miscellaneous Pages / Mockups - Default Template" 2:33941): the solid header, the
 * title and the content in a 912px column (columns and wide blocks 1112px), styled by .default-page.
 */
class Page extends Composer
{
    protected static $views = ['page'];

    public function with(): array
    {
        $content = (string) get_post_field('post_content', get_queried_object_id());

        return [
            'isSectionPage' => str_contains($content, '<!-- wp:radicle/'),
        ];
    }
}
