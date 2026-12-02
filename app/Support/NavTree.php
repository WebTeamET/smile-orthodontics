<?php

namespace App\Support;

/**
 * Builds a nested array from a menu location (Appearance → Menus), with
 * `current` / `currentAncestor` flags from WordPress's own menu-item logic.
 */
class NavTree
{
    /** @var array<string, array> per-request cache keyed by location */
    private static array $cache = [];

    /**
     * @return array<int, array{id:int,title:string,url:string,label:bool,target:string,current:bool,currentAncestor:bool,children:array}>
     */
    public static function forLocation(string $location): array
    {
        if (array_key_exists($location, self::$cache)) {
            return self::$cache[$location];
        }

        $menu = self::menu($location);
        if (! $menu) {
            return self::$cache[$location] = [];
        }

        $items = wp_get_nav_menu_items($menu->term_id, ['update_post_term_cache' => false]) ?: [];
        // Adds current-menu-item / current-menu-ancestor classes, exactly as wp_nav_menu() does.
        _wp_menu_item_classes_by_context($items);

        // Pages that aren't in the menu still light up their section (see NavActive).
        NavActive::apply($items);

        $byParent = [];
        foreach ($items as $item) {
            $classes = (array) $item->classes;
            $byParent[(int) $item->menu_item_parent][] = [
                'id' => (int) $item->ID,
                'title' => html_entity_decode($item->title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'url' => $item->url,
                // A custom link with URL "#" (or none) is a label that only opens its submenu
                // (New Patients, as on the old site); the header prints it as a button, not a link.
                'label' => in_array(trim((string) $item->url), ['', '#'], true),
                'target' => $item->target === '_blank' ? '_blank' : '',
                'current' => in_array('current-menu-item', $classes, true),
                'currentAncestor' => (bool) array_intersect(['current-menu-ancestor', 'current-menu-parent'], $classes),
                'children' => [],
            ];
        }

        $build = function (int $parent) use (&$build, $byParent): array {
            return array_map(function (array $node) use ($build) {
                $node['children'] = $build($node['id']);

                return $node;
            }, $byParent[$parent] ?? []);
        };

        return self::$cache[$location] = $build(0);
    }

    /** Menu name, used as the footer column heading. */
    public static function name(string $location): string
    {
        $menu = self::menu($location);

        return $menu ? $menu->name : '';
    }

    private static function menu(string $location): \WP_Term|false
    {
        $menuId = get_nav_menu_locations()[$location] ?? 0;

        return $menuId ? wp_get_nav_menu_object($menuId) : false;
    }
}
