<?php

namespace App\Support;

use WP_Query;
use WP_Term;

/**
 * Blog listing pages (Figma "Footer Page - Ortho 101 - Blog" 2:28434): the Posts page and every post
 * archive (category, tag, author, date). index.blade.php renders them all with the same layout; the
 * data comes from App\View\Composers\BlogArchive. The site search results (Figma "Mockups - Search
 * Results" 2:33633, search.blade.php) use the same layout and composer.
 *
 * Only the Posts page has the category filter and the search field. Both are plain GET parameters on
 * the Posts page URL (/blog/?category=braces&q=retainer) instead of WordPress's own `cat` / `s`, so the
 * page stays the Posts page (same banner, title and template) rather than turning into a category
 * archive or the site search.
 */
class Blog
{
    public const CATEGORY_PARAM = 'category';

    public const SEARCH_PARAM = 'q';

    /** 4 rows of 3 cards, as in Figma. Overrides Settings → Reading on these pages only. */
    public const PER_PAGE = 12;

    /** Pages rendered with the blog layout: index.blade.php (Posts page, archives) and search.blade.php. */
    public static function isListing(): bool
    {
        return is_home() || is_archive() || is_search();
    }

    /** The filter and the search field: the Posts page only, never the category / author / … archives. */
    public static function hasTools(): bool
    {
        return is_home();
    }

    /** The Posts page (Settings → Reading), or the home page when none is set. */
    public static function url(): string
    {
        $page = (int) get_option('page_for_posts');

        return $page ? (string) get_permalink($page) : home_url('/');
    }

    /** The category picked in the filter, when it exists. */
    public static function category(): ?WP_Term
    {
        $slug = sanitize_title(self::param(self::CATEGORY_PARAM));
        $term = $slug !== '' ? get_category_by_slug($slug) : false;

        return $term instanceof WP_Term ? $term : null;
    }

    /** The search words, plain text, at most 100 characters. */
    public static function search(): string
    {
        return mb_substr(trim(sanitize_text_field(self::param(self::SEARCH_PARAM))), 0, 100);
    }

    /** Is the Posts page showing a filtered or searched list? */
    public static function isFiltered(): bool
    {
        return is_home() && (self::category() !== null || self::search() !== '');
    }

    /** Posts page URL for a filter / search state (empty values are left out). Always page 1. */
    public static function filterUrl(?string $category, string $search): string
    {
        return add_query_arg(array_filter([
            self::CATEGORY_PARAM => $category ? rawurlencode($category) : null,
            self::SEARCH_PARAM => $search !== '' ? rawurlencode($search) : null,
        ]), self::url());
    }

    /**
     * pre_get_posts: 12 posts per page on every blog listing and the site search results, plus the
     * Posts page's filter and search. The query flags (is_home, is_search) were set before this runs,
     * so the Posts page stays the Posts page.
     */
    public static function adjustQuery(WP_Query $query): void
    {
        if (is_admin() || ! $query->is_main_query() || $query->is_feed()) {
            return;
        }

        if (! $query->is_home() && ! $query->is_archive() && ! $query->is_search()) {
            return;
        }

        $query->set('posts_per_page', self::PER_PAGE);

        if (! $query->is_home()) {
            return;
        }

        if ($term = self::category()) {
            $query->set('tax_query', [[
                'taxonomy' => 'category',
                'field' => 'term_id',
                'terms' => [$term->term_id],
                'include_children' => true,
            ]]);
        }

        if (($search = self::search()) !== '') {
            $query->set('s', $search);
        }
    }

    /** A GET parameter as an unslashed string ('' when missing or not a string, e.g. ?q[]=x). */
    private static function param(string $key): string
    {
        $value = $_GET[$key] ?? '';

        return is_string($value) ? wp_unslash($value) : '';
    }
}
