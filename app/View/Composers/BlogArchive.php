<?php

namespace App\View\Composers;

use App\Blocks\InnerBanner;
use App\Branding\Branding;
use App\Support\Blog;
use Roots\Acorn\View\Composer;
use WP_Post;
use WP_Term;
use WP_User;

/**
 * Blog listings (Figma "Footer Page - Ortho 101 - Blog" 2:28434) and the site search results (Figma
 * "Mockups - Search Results" 2:33633): the inner banner, the category filter (Posts page only), the
 * search field (Posts page: searches the blog; search results: searches the site), the cards and the
 * page links. Which pages use it and how the blog filter / search work: App\Support\Blog.
 */
class BlogArchive extends Composer
{
    protected static $views = ['partials.blog-archive'];

    /** @var array<int, array> parse_blocks() per post ID, shared by the card photo and excerpt. */
    private array $blocks = [];

    public function with(): array
    {
        $isSearch = is_search();
        $hasFilter = Blog::hasTools();
        $category = $hasFilter ? Blog::category() : null;

        return [
            'banner' => $this->banner(),
            'isSearch' => $isSearch,
            'hasFilter' => $hasFilter,
            'filterOptions' => $hasFilter ? $this->filterOptions($category, Blog::search()) : [],
            'filterLabel' => $category ? self::plain($category->name) : __('All', 'sage'),
            'searchForm' => $this->searchForm($category),
            // Figma's search results hide the date / category row (pages have neither).
            'showMeta' => ! $isSearch,
            'cards' => $this->cards(),
            'pagination' => $this->pagination(),
            'empty' => $this->emptyState($category),
        ];
    }

    /** The radicle/inner-banner block, as on every inner page (the header sits on it, see HeroDetector). */
    private function banner(): string
    {
        return render_block([
            'blockName' => 'radicle/inner-banner',
            'attrs' => ['title' => $this->title(), 'imageId' => $this->bannerImage()],
            'innerBlocks' => [],
            'innerHTML' => '',
            'innerContent' => [],
        ]);
    }

    /** Banner title (HTML-safe): "Blog", "Search Results", the category / tag name, "Posts by …", the month, … */
    private function title(): string
    {
        if (is_home()) {
            $page = (int) get_option('page_for_posts');

            return $page ? esc_html(get_the_title($page)) : esc_html__('Blog', 'sage');
        }

        if (is_search()) {
            return esc_html__('Search Results', 'sage');
        }

        $author = is_author() ? get_queried_object() : null;
        if ($author instanceof WP_User) {
            /* translators: %s: author name */
            return esc_html(sprintf(__('Posts by %s', 'sage'), $author->display_name));
        }

        // WordPress's own archive title without its "Category:" / "Tag:" / "Month:" prefix.
        add_filter('get_the_archive_title_prefix', '__return_empty_string');
        $title = get_the_archive_title();
        remove_filter('get_the_archive_title_prefix', '__return_empty_string');

        return $title;
    }

    /** Branding → Blog & Search Banners: the page's own photo, else the Blog page photo (0 = no photo, grey band). */
    private function bannerImage(): int
    {
        $branding = Branding::get();

        $own = match (true) {
            is_search() => $branding['search_banner_id'],
            is_category(), is_tag() => $branding['blog_category_banner_id'],
            is_author() => $branding['blog_author_banner_id'],
            default => 0,
        };

        return (int) ($own ?: $branding['blog_banner_id']);
    }

    /** @return array<int, array{name: string, url: string, current: bool}> "All", then every category with posts (A–Z). */
    private function filterOptions(?WP_Term $current, string $search): array
    {
        $options = [[
            'name' => __('All', 'sage'),
            'url' => Blog::filterUrl(null, $search),
            'current' => $current === null,
        ]];

        foreach (get_categories(['hide_empty' => true]) as $term) {
            $options[] = [
                'name' => self::plain($term->name),
                'url' => Blog::filterUrl($term->slug, $search),
                'current' => $current?->term_id === $term->term_id,
            ];
        }

        return $options;
    }

    /**
     * The search field: on the search results it searches the whole site (WordPress's `s`, like the
     * header search); on the Posts page it searches the blog (Blog::SEARCH_PARAM, keeping the category).
     *
     * @return array{action: string, name: string, value: string, label: string, hidden: array<string, string>}|null
     */
    private function searchForm(?WP_Term $category): ?array
    {
        if (is_search()) {
            return [
                'action' => home_url('/'),
                'name' => 's',
                'value' => get_search_query(false),
                'label' => __('Search the site', 'sage'),
                'hidden' => [],
            ];
        }

        if (! Blog::hasTools()) {
            return null;
        }

        return [
            'action' => Blog::url(),
            'name' => Blog::SEARCH_PARAM,
            'value' => Blog::search(),
            'label' => __('Search the blog', 'sage'),
            'hidden' => $category ? [Blog::CATEGORY_PARAM => $category->slug] : [],
        ];
    }

    /** @return array{message: string, link: ?array{url: string, text: string}} Shown when there are no cards. */
    private function emptyState(?WP_Term $category): array
    {
        if (is_search()) {
            $query = get_search_query(false);

            return [
                'message' => $query === ''
                    ? __('Type a word or two in the search field to search the site.', 'sage')
                    /* translators: %s: the search words */
                    : sprintf(__('Sorry, nothing matched “%s”. Try different or fewer words.', 'sage'), $query),
                'link' => null,
            ];
        }

        $allPosts = ['url' => Blog::url(), 'text' => __('View all posts', 'sage')];

        if (is_home() && ($category || Blog::search() !== '')) {
            return [
                'message' => __('No posts match your search. Try other words or another category.', 'sage'),
                'link' => $allPosts,
            ];
        }

        return [
            'message' => __('There are no posts here yet.', 'sage'),
            'link' => is_home() ? null : $allPosts,
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function cards(): array
    {
        $branding = Branding::get();
        $fallbackId = (int) $branding['blog_card_image_id'];

        // Results with no photo at all: the logo on Blue 1 (most imported posts have none).
        $logo = Branding::image((int) $branding['logo_id'], 'medium', [
            'class' => 'blog-card__logo',
            'alt' => '',
            'loading' => 'lazy',
            'decoding' => 'async',
        ]);

        return array_map(fn (WP_Post $post) => [
            'url' => (string) get_permalink($post),
            'title' => get_the_title($post), // HTML-safe, printed like the_title()
            'label' => self::plain(wp_strip_all_tags(get_the_title($post))),
            'image' => $this->image($post, $fallbackId),
            'logo' => $logo,
            'date' => get_the_date('m/d/y', $post),
            'dateIso' => get_the_date('c', $post),
            'categories' => array_map(fn (WP_Term $term) => [
                'name' => self::plain($term->name),
                'url' => (string) get_category_link($term),
            ], get_the_category($post->ID)),
            'excerpt' => $this->excerpt($post),
        ], array_values(array_filter($GLOBALS['wp_query']->posts ?? [], fn ($post) => $post instanceof WP_Post)));
    }

    /**
     * Card photo: the featured image, else Branding's default post photo. Pages in the search results
     * try the first Media Library image in their text and their inner banner photo before the default.
     * Posts skip those, so every post without its own photo shows the same one (client 2026-12-01).
     * '' = none (the card shows the logo instead). The link around it is hidden from screen readers
     * (the title link follows), so alt is empty.
     */
    private function image(WP_Post $post, int $fallbackId): string
    {
        $id = (int) get_post_thumbnail_id($post);

        if (! $id && $post->post_type !== 'post') {
            if (preg_match('/wp-image-(\d+)/', $post->post_content, $match) && wp_attachment_is_image((int) $match[1])) {
                $id = (int) $match[1];
            }

            $id = $id ?: $this->bannerImageOf($post);
        }

        $id = $id ?: $fallbackId;

        if ($id && $id === $fallbackId) {
            // The default photo is a 1440 × 330 strip cropped to the card, which is taller than its
            // smaller copies (768 × 176): always the full file, no srcset, or it would blur.
            add_filter('wp_calculate_image_srcset', '__return_false');
            $html = wp_get_attachment_image($id, 'full', false, [
                'class' => 'blog-card__img blog-default-img', // centred on her in the crop
                'alt' => '',
                'loading' => 'lazy',
                'decoding' => 'async',
            ]);
            remove_filter('wp_calculate_image_srcset', '__return_false');

            return $html;
        }

        return $id ? wp_get_attachment_image($id, 'medium_large', false, [
            'class' => 'blog-card__img',
            'alt' => '',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '(min-width: 1200px) 379px, (min-width: 641px) 45vw, 90vw',
        ]) : '';
    }

    /** The photo of the page's radicle/inner-banner block (its default when the block keeps it), or 0. */
    private function bannerImageOf(WP_Post $post): int
    {
        foreach ($this->blocks($post) as $block) {
            if ($block['blockName'] === 'radicle/inner-banner') {
                $id = (int) ($block['attrs']['imageId'] ?? InnerBanner::attributes()['imageId']['default']);

                return wp_attachment_is_image($id) ? $id : 0;
            }
        }

        return 0;
    }

    /**
     * Plain-text excerpt (first 40 words): the post's own excerpt, else its text, else (block pages,
     * whose text is stored in the radicle/* blocks' `content`) the blocks' text, else the Rank Math
     * meta description. Not get_the_excerpt(): the theme's excerpt_more filter adds a "Continued"
     * link. CSS clamps it to 3 lines (4 in the search results) with "…".
     */
    private function excerpt(WP_Post $post): string
    {
        $sources = [
            fn () => has_excerpt($post) ? $post->post_excerpt : '',
            fn () => excerpt_remove_blocks(strip_shortcodes($post->post_content)),
            fn () => $this->blockText($post),
            fn () => (string) get_post_meta($post->ID, 'rank_math_description', true),
        ];

        foreach ($sources as $source) {
            // A space before each tag keeps words in separate paragraphs apart once the tags are gone.
            $text = wp_trim_words(str_replace('<', ' <', $source()), 40, '');
            if ($text !== '') {
                return self::plain($text);
            }
        }

        return '';
    }

    /** Text of the first few radicle/* blocks with a `content` attribute (block pages store their copy there). */
    private function blockText(WP_Post $post): string
    {
        $parts = [];
        $walk = function (array $blocks) use (&$walk, &$parts): void {
            foreach ($blocks as $block) {
                if (count($parts) >= 3) {
                    return;
                }

                $content = $block['attrs']['content'] ?? null;
                if (is_string($content) && str_starts_with((string) $block['blockName'], 'radicle/')) {
                    $parts[] = $content;
                }

                $walk($block['innerBlocks'] ?? []);
            }
        };
        $walk($this->blocks($post));

        return implode(' ', $parts);
    }

    /** @return array<int, array> */
    private function blocks(WP_Post $post): array
    {
        return $this->blocks[$post->ID] ??= has_blocks($post->post_content) ? parse_blocks($post->post_content) : [];
    }

    /**
     * Page links: Previous, the first and last page and two either side of the current one, Next.
     * A gap of a single page shows that page rather than "…" (null).
     *
     * @return array{prev: ?string, next: ?string, pages: array<int, ?array{number: int, url: string, current: bool}>}|null
     */
    private function pagination(): ?array
    {
        $total = (int) ($GLOBALS['wp_query']->max_num_pages ?? 0);
        if ($total < 2) {
            return null;
        }

        $current = min($total, max(1, (int) get_query_var('paged')));

        $visible = array_filter(
            array_unique([1, $total, ...range($current - 2, $current + 2)]),
            fn (int $n) => $n >= 1 && $n <= $total,
        );
        sort($visible);

        $page = fn (int $n) => ['number' => $n, 'url' => get_pagenum_link($n, false), 'current' => $n === $current];

        $pages = [];
        $last = 0;
        foreach ($visible as $n) {
            if ($n - $last === 2) {
                $pages[] = $page($n - 1);
            } elseif ($n - $last > 2) {
                $pages[] = null;
            }
            $pages[] = $page($n);
            $last = $n;
        }

        return [
            'prev' => $current > 1 ? get_pagenum_link($current - 1, false) : null,
            'next' => $current < $total ? get_pagenum_link($current + 1, false) : null,
            'pages' => $pages,
        ];
    }

    /** Stored text (term names, titles) holds HTML entities; Blade's {{ }} escapes it again, so decode first. */
    private static function plain(string $text): string
    {
        return html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
