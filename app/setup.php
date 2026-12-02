<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    // Same web fonts as the front end (config/theme.php → fonts), so blocks
    // render with the real typefaces inside the editor iframe.
    foreach (array_filter(config('theme.fonts', [])) as $fontCss) {
        $settings['styles'][] = [
            'css' => "@import url('{$fontCss}');",
        ];
    }

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_action('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    if (! Vite::isRunningHot()) {
        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }
    }
    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the theme favicon in wp-admin and on the login screen too.
 *
 * @return void
 */
foreach (['admin_head', 'login_head'] as $hook) {
    add_action($hook, function () {
        echo view('partials.favicon')->render();
    });
}

/**
 * Login screen in the site's look (resources/css/login.css): the Branding logo (linking to the
 * site), the Barrington office photo under a Blue 1 overlay, the site's fonts and colours.
 * The two images go in as CSS variables, so the stylesheet stays a plain built file.
 *
 * @return void
 */
add_action('login_enqueue_scripts', function () {
    wp_enqueue_style('smile-login', Vite::asset('resources/css/login.css'), ['login'], null);

    $seed = (array) get_option(Blocks\Hero::SEED_OPTION, []);
    $logo = (int) (Branding\Branding::get()['logo_id'] ?? 0) ?: (int) ($seed['logo'] ?? 0);
    $photo = (int) ($seed['hero_slide_3'] ?? 0);

    $css = [];
    $logoSrc = $logo ? wp_get_attachment_image_src($logo, 'full') : false;
    if ($logoSrc) {
        // The header's size: at most 141 × 80 (Branding's logo.png), never scaled up (a small logo blurs).
        [$url, $w, $h] = $logoSrc;
        $scale = ($w && $h) ? min(1, 141 / $w, 80 / $h) : 1;
        // Drawn from the sharpest file: its hand-made logo@2x.png (Support\RetinaImage), else the
        // 768px copy of a large logo, else the file itself.
        $copies = Support\RetinaImage::copies($logo);
        $url = $copies ? end($copies) : (wp_get_attachment_image_url($logo, 'medium_large') ?: $url);
        $css[] = sprintf('--login-logo: url("%s");', esc_url($url));
        if ($w && $h) {
            $css[] = sprintf('--login-logo-w: %dpx; --login-logo-h: %dpx;', round($w * $scale), round($h * $scale));
        }
    }
    if ($photo && ($bg = wp_get_attachment_image_url($photo, '2048x2048'))) {
        $css[] = sprintf('--login-bg: url("%s");', esc_url($bg));
    }

    if ($css) {
        wp_add_inline_style('smile-login', ':root { '.implode(' ', $css).' }');
    }
});

add_action('login_head', function () {
    echo view('partials.fonts')->render();
});

add_filter('login_headerurl', fn () => home_url('/'));
add_filter('login_headertext', fn () => get_bloginfo('name'));

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/*
 * On-demand block CSS is left on (PageSpeed, 2026-11-27). The Sage starter turned it off here,
 * which loaded WordPress's whole block stylesheet (138 KB, render-blocking) on every page. Since
 * WordPress 6.9, classic themes load only the CSS of the blocks a page uses and move it into the
 * <head> (wp_load_classic_theme_block_styles_on_demand()), so there's no flash of unstyled content.
 */

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus (header + footer columns, see config/theme.php).
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus(config('theme.menus'));

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Page excerpts: a default-template page shows its manual excerpt as the small line under the
     * title (Figma "Default Template" 2:33941; partials/page-header).
     */
    add_post_type_support('page', 'excerpt');

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});
