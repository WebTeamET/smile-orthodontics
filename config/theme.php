<?php

/**
 * Theme settings shared with smileorthodontics.com (config/theme.php there): web fonts and menu locations.
 */
return [
    /**
     * Web fonts (loaded on the front end by resources/views/partials/fonts.blade.php).
     *
     * - Open Sans: Google Fonts (body copy).
     *   when empty, headings fall back to Open Sans (see resources/css/common/theme.css).
     */
    'fonts' => [
        'google' => 'https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap',
        'typekit' => 'https://use.typekit.net/tfp3hnv.css',
    ],

    /**
     * Navigation menus (registered in app/setup.php).
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    'menus' => [
        'primary_navigation' => __('Header Menu', 'sage'),
        // Footer columns: the menu's name is shown as the column heading.
        'footer_column_1' => __('Footer Column 1', 'sage'),
        'footer_column_2' => __('Footer Column 2', 'sage'),
        'footer_column_3' => __('Footer Column 3', 'sage'),
        'footer_legal' => __('Footer Bottom Links', 'sage'),
    ],
];
