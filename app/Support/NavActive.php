<?php

namespace App\Support;

use App\PostTypes\TeamMember;

/**
 * Active-menu rules for pages that are not in the menu themselves, applied on top of
 * WordPress's own current-menu-item / current-menu-ancestor classes (used by NavTree):
 *  - team member pages count as their listing page (Meet Our Team), under About Us;
 *  - pages nested deeper than the menu (Treatments → Appliances → Rapid Palatal Expander) make
 *    their nearest parent page that is in the menu, and its menu parents, the active section.
 */
class NavActive
{
    /** @param \WP_Post[] $items menu items, already run through _wp_menu_item_classes_by_context() */
    public static function apply(array $items): void
    {
        if (is_singular(TeamMember::TYPE)) {
            $listing = get_page_by_path(TeamMember::PARENT_PATH);
            if ($listing) {
                self::markPage($items, $listing->ID, 'current-menu-item');
            }

            return;
        }

        if (! is_page() || self::hasCurrent($items)) {
            return;
        }

        foreach (get_post_ancestors(get_queried_object_id()) as $pageId) {
            if (self::markPage($items, (int) $pageId, 'current-menu-ancestor')) {
                return;
            }
        }
    }

    /**
     * Adds $class to the menu item(s) linking to $pageId and `current-menu-ancestor` to their menu
     * parents. Returns false when the page is not in this menu.
     *
     * @param \WP_Post[] $items
     */
    private static function markPage(array $items, int $pageId, string $class): bool
    {
        $matches = array_filter($items, fn ($item) => $item->object === 'page' && (int) $item->object_id === $pageId);
        $byId = array_column($items, null, 'ID');

        foreach ($matches as $item) {
            $item->classes[] = $class;
            // Walk up the menu tree: every parent item is part of the active section.
            for (
                $up = (int) $item->menu_item_parent;
                $up && array_key_exists($up, $byId);
                $up = (int) $byId[$up]->menu_item_parent
            ) {
                $byId[$up]->classes[] = 'current-menu-ancestor';
            }
        }

        return $matches !== [];
    }

    /** @param \WP_Post[] $items */
    private static function hasCurrent(array $items): bool
    {
        $current = ['current-menu-item', 'current-menu-ancestor', 'current-menu-parent'];

        return array_filter($items, fn ($item) => array_intersect($current, (array) $item->classes) !== []) !== [];
    }
}
