<?php

namespace App\View\Composers;

use App\Branding\Branding;
use App\Support\NavTree;
use Roots\Acorn\View\Composer;

class Footer extends Composer
{
    protected static $views = ['sections.footer'];

    public function with(): array
    {
        $columns = [];
        foreach (['footer_column_1', 'footer_column_2', 'footer_column_3'] as $location) {
            $items = NavTree::forLocation($location);
            if ($items) {
                $columns[] = ['title' => NavTree::name($location), 'items' => $items, 'id' => $location];
            }
        }

        return [
            'branding' => Branding::get(),
            'columns' => $columns,
            'legal' => NavTree::forLocation('footer_legal'),
        ];
    }
}
