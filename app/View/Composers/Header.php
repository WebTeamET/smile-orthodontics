<?php

namespace App\View\Composers;

use App\Branding\Branding;
use App\Support\HeroDetector;
use App\Support\NavTree;
use Roots\Acorn\View\Composer;

class Header extends Composer
{
    protected static $views = ['sections.header'];

    public function with(): array
    {
        return [
            'branding' => Branding::get(),
            'menu' => NavTree::forLocation('primary_navigation'),
            // Transparent header over a hero; solid white everywhere else.
            'overHero' => HeroDetector::pageStartsWithHero(),
        ];
    }
}
