<?php

namespace App\Blocks\Concerns;

/**
 * `listItems` attribute: a bulleted list (array of inline-HTML strings) rendered with
 * resources/views/partials/bullet-list.blade.php. Editor: BulletList* in editor/shared.jsx.
 */
trait HasListItems
{
    protected static function listItemsAttribute(array $default = []): array
    {
        return ['type' => 'array', 'default' => $default, 'items' => ['type' => 'string']];
    }

    /** @return string[] Non-empty items only (an empty row in the editor renders nothing). */
    protected static function listItems(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_filter(
            array_map(fn ($item) => is_string($item) ? $item : '', $items),
            fn (string $item) => trim(wp_strip_all_tags($item)) !== '',
        ));
    }
}
