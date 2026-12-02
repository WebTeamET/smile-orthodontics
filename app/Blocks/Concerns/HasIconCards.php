<?php

namespace App\Blocks\Concerns;

/**
 * Icon cards ({iconId, title, content}) rendered with resources/views/partials/icon-card.blade.php.
 * Editor: IconCardsPanels / IconCardItem in resources/js/editor/shared.jsx.
 */
trait HasIconCards
{
    /** @return array<int, array{iconId:int, title:string, content:string}> cards with an icon, title or text */
    protected static function iconCards(mixed $cards): array
    {
        if (! is_array($cards)) {
            return [];
        }

        $cards = array_map(fn ($c) => array_merge(
            ['iconId' => 0, 'title' => '', 'content' => ''],
            is_array($c) ? $c : [],
        ), $cards);

        return array_values(array_filter(
            $cards,
            fn ($c) => $c['iconId'] || trim(wp_strip_all_tags($c['title'] . $c['content'])) !== '',
        ));
    }
}
