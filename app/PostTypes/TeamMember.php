<?php

namespace App\PostTypes;

use WP_Post;

/**
 * Team members (admin: "Team Members"). Each one has its own page at /team/{slug}/
 * (Figma: "Meet Our Team (Member Landing Page)").
 *
 *  - Title          = name
 *  - Content        = bio
 *  - Featured image = photo
 *  - Order          = position in the team grid (Page Attributes → Order)
 *  - "team_role"    = role, e.g. "Office<br>Manager" (<br> = line break on the grid card)
 *
 * Listed by the Team Grid block (app/Blocks/TeamGrid.php); single page:
 * resources/views/single-team_member.blade.php.
 */
class TeamMember
{
    public const TYPE = 'team_member';

    public const ROLE_META = 'team_role';

    /** URL base of a member page: /team/{slug}/ (client's choice). */
    public const SLUG = 'team';

    /** The page that lists the team (Back to Members, menu highlighting, banner). */
    public const PARENT_PATH = 'about-us/meet-our-team';

    public static function boot(): void
    {
        add_action('init', [self::class, 'register']);
        add_action('add_meta_boxes', [self::class, 'addRoleBox']);
        add_action('save_post_' . self::TYPE, [self::class, 'saveRole'], 10, 2);
    }

    public static function register(): void
    {
        register_post_type(self::TYPE, [
            'labels' => [
                'name' => __('Team Members', 'radicle'),
                'singular_name' => __('Team Member', 'radicle'),
                'add_new_item' => __('Add Team Member', 'radicle'),
                'edit_item' => __('Edit Team Member', 'radicle'),
                'all_items' => __('All Team Members', 'radicle'),
                'featured_image' => __('Photo', 'radicle'),
                'set_featured_image' => __('Set photo', 'radicle'),
            ],
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-groups',
            'menu_position' => 21,
            'supports' => ['title', 'editor', 'thumbnail', 'page-attributes', 'revisions'],
            'has_archive' => false,
            'rewrite' => ['slug' => self::SLUG, 'with_front' => false],
        ]);

        register_post_meta(self::TYPE, self::ROLE_META, [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => [self::class, 'sanitizeRole'],
            'auth_callback' => fn () => current_user_can('edit_posts'),
        ]);
    }

    /** Role text: plain text plus <br> line breaks only. */
    public static function sanitizeRole($value): string
    {
        return trim(wp_kses((string) $value, ['br' => []]));
    }

    public static function addRoleBox(): void
    {
        add_meta_box('smile-team-role', __('Role', 'radicle'), [self::class, 'renderRoleBox'], self::TYPE, 'side', 'high');
    }

    public static function renderRoleBox(WP_Post $post): void
    {
        wp_nonce_field('smile_team_role', 'smile_team_role_nonce');
        printf(
            '<p><input type="text" class="widefat" name="smile_team_role" value="%s" placeholder="%s"></p><p class="description">%s</p>',
            esc_attr(get_post_meta($post->ID, self::ROLE_META, true)),
            esc_attr__('e.g. Office Manager', 'radicle'),
            esc_html__('Shown under the name. Use <br> for a line break on the team grid card.', 'radicle'),
        );
    }

    public static function saveRole(int $postId, WP_Post $post): void
    {
        if (
            ! isset($_POST['smile_team_role_nonce'])
            || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['smile_team_role_nonce'])), 'smile_team_role')
            || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
            || ! current_user_can('edit_post', $postId)
        ) {
            return;
        }

        update_post_meta($postId, self::ROLE_META, self::sanitizeRole(wp_unslash($_POST['smile_team_role'] ?? '')));
    }

    /** @return WP_Post[] Published members in grid order. */
    public static function ordered(): array
    {
        return get_posts([
            'post_type' => self::TYPE,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
            'no_found_rows' => true,
        ]);
    }

    /** @return array{0: ?WP_Post, 1: ?WP_Post} [previous, next] in grid order (no wrap-around). */
    public static function neighbours(WP_Post $post): array
    {
        $ids = array_map(fn (WP_Post $p) => $p->ID, $members = self::ordered());
        $i = array_search($post->ID, $ids, true);
        if ($i === false) {
            return [null, null];
        }

        return [$members[$i - 1] ?? null, $members[$i + 1] ?? null];
    }

    /** Role on one line (pop the <br>s), for headings. */
    public static function roleLine(WP_Post $post): string
    {
        return trim(preg_replace('/\s*<br\s*\/?>\s*/i', ' ', (string) get_post_meta($post->ID, self::ROLE_META, true)));
    }

    public static function listingUrl(): string
    {
        $page = get_page_by_path(self::PARENT_PATH);

        return $page ? get_permalink($page) : home_url('/' . self::PARENT_PATH . '/');
    }
}
