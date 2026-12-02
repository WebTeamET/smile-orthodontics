<?php

namespace App\View\Composers;

use App\Branding\Branding;
use Roots\Acorn\View\Composer;

/**
 * Blog post page (Figma "Ortho 101 - Blog - Single Post"): the back link, the date and category
 * line and the previous / next post links. The title and page links come from the Post composer.
 */
class SinglePost extends Composer
{
    protected static $views = ['partials.content-single'];

    public function with(): array
    {
        return [
            'blogUrl' => $this->blogUrl(),
            'titleHtml' => $this->titleHtml(),
            'image' => $this->image(),
            'date' => get_the_date('m/d/y'),
            'dateIso' => get_the_date('c'),
            'categories' => $this->categories(),
            'previousPost' => $this->adjacent(true),
            'nextPost' => $this->adjacent(false),
        ];
    }

    /**
     * The title with a line break after its first colon, as Figma sets it ("The Orthodontic
     * Consultation:" / "What Really Happens at Your First Visit?"). Titles without a colon are unchanged.
     * Phones hide the break (.blog-single__title-break): there it would only add a line.
     */
    private function titleHtml(): string
    {
        $title = get_the_title();
        $parts = preg_split('/:\s+/u', $title, 2);

        return count($parts) === 2 && trim($parts[0]) !== '' && trim($parts[1]) !== ''
            ? $parts[0].':<br class="blog-single__title-break"> '.$parts[1]
            : $title;
    }

    /** The Posts page (Settings → Reading), or the home page when none is set. */
    private function blogUrl(): string
    {
        $page = (int) get_option('page_for_posts');

        return $page ? (string) get_permalink($page) : home_url('/');
    }

    /**
     * The featured image, else Branding's default post photo, else ''. It's the page's largest image
     * (LCP), so it loads eagerly. A featured image with no alt text in the Media Library falls back to
     * the post title.
     */
    private function image(): string
    {
        if (! has_post_thumbnail()) {
            return $this->defaultImage();
        }

        $alt = trim((string) get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true));

        return (string) get_the_post_thumbnail(null, 'full', [
            'class' => 'blog-single__img',
            'alt' => $alt !== '' ? $alt : wp_strip_all_tags(get_the_title()),
            'loading' => 'eager',
            'fetchpriority' => 'high',
            'decoding' => 'async',
            'sizes' => '(min-width: 1200px) 1000px, 100vw',
        ]);
    }

    /**
     * Branding → Blog & Search Banners → Default post photo (client 2026-12-01: one photo for every
     * post until the practice sends post images). It's shown whole from 769px (.blog-default-img),
     * not cropped to 5:2. Decorative (it isn't about the post), so alt is empty. Always the full file
     * (no srcset): phones crop it to 3:2, taller than its smaller copies, which would blur it.
     */
    private function defaultImage(): string
    {
        $id = (int) Branding::get()['blog_card_image_id'];
        if (! $id) {
            return '';
        }

        add_filter('wp_calculate_image_srcset', '__return_false');
        $html = (string) wp_get_attachment_image($id, 'full', false, [
            'class' => 'blog-single__img blog-default-img',
            'alt' => '',
            'loading' => 'eager',
            'fetchpriority' => 'high',
            'decoding' => 'async',
        ]);
        remove_filter('wp_calculate_image_srcset', '__return_false');

        return $html;
    }

    /** @return array<int, array{name: string, url: string}> */
    private function categories(): array
    {
        return array_map(fn ($term) => [
            'name' => $term->name,
            'url' => (string) get_category_link($term),
        ], get_the_category());
    }

    /**
     * Previous = the older post, next = the newer one (WordPress's own meaning).
     *
     * @return array{url: string, title: string}|null
     */
    private function adjacent(bool $previous): ?array
    {
        $post = get_adjacent_post(false, '', $previous);

        if (! $post) {
            return null;
        }

        return [
            'url' => (string) get_permalink($post),
            'title' => wp_strip_all_tags(get_the_title($post)),
        ];
    }
}
