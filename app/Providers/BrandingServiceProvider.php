<?php

namespace App\Providers;

use App\Blocks\CommonContent;
use App\Branding\Branding;
use Illuminate\Support\ServiceProvider;

/**
 * Appearance → Branding.
 *
 * Data uses the same layer as smileorthodontics.com: one `smile_branding` option with the same keys and
 * shapes, read and written only through App\Branding\Branding (copied from that project). Modules copied
 * from there that call Branding::get() / image() / href() work unchanged.
 *
 * The admin page follows the Pleasanton approach: one Alpine component (resources/views/admin/branding.blade.php)
 * where each card saves on its own over AJAX. Action: save_branding_{section}_settings.
 * Nonce: branding_{section}_settings_nonce. Sections and their keys: Branding::SECTIONS.
 */
class BrandingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind this instance so other code can resolve it via app(BrandingServiceProvider::class)
        $this->app->instance(self::class, $this);

        // Add menu under Appearance
        add_action('admin_menu', fn () => add_theme_page(
            'Branding',
            'Branding',
            'manage_options',
            'theme-branding',
            [$this, 'renderAdminPage']
        ));

        // Load WP media uploader + Alpine on this page only
        add_action('admin_enqueue_scripts', function ($hook) {
            if ($hook !== 'appearance_page_theme-branding') {
                return;
            }
            wp_enqueue_media();
            // Pinned version: a floating 3.x.x tag could change behaviour without notice.
            wp_enqueue_script('alpinejs', 'https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js', [], null, [
                'in_footer' => true,
                'strategy' => 'defer',
            ]);
        });

        // AJAX handlers (logged-in users only), one per card
        foreach (array_keys(Branding::SECTIONS) as $section) {
            add_action("wp_ajax_save_branding_{$section}_settings", fn () => $this->saveSection($section));
        }

        // Header / body / footer code from Appearance → Branding, printed as-is
        foreach (Branding::SCRIPT_HOOKS as $key => $hook) {
            add_action($hook, function () use ($key) {
                echo Branding::get()[$key];
            });
        }
    }

    public function renderAdminPage(): void
    {
        $branding = Branding::get();

        // One settings array per card, holding only that card's keys
        $sections = array_map(fn (array $keys) => array_intersect_key($branding, array_flip($keys)), Branding::SECTIONS);

        // Images are stored as attachment IDs (as in smileorthodontics.com); the page needs preview URLs for them
        $media = [];
        $ids = array_merge(
            [$branding['logo_id']],
            array_column($branding['trust_logos'], 'id'),
            $branding['instagram_images'],
            array_map(fn (string $key) => $branding[$key], Branding::SECTIONS['blog']),
            [$branding['error_image_id']],
        );
        foreach (array_filter(array_map('absint', $ids)) as $id) {
            $media[$id] = wp_get_attachment_image_url($id, 'medium') ?: '';
        }

        echo view('admin.branding', [
            'sections' => $sections,
            'media' => $media,
            'networks' => Branding::SOCIAL_NETWORKS,
            // Contact Form 7 forms for the appointment popup select (ID → title)
            'forms' => wp_list_pluck(get_posts([
                'post_type' => CommonContent::FORM_POST_TYPE,
                'post_status' => 'publish',
                'numberposts' => -1,
                'orderby' => 'title',
                'order' => 'ASC',
            ]), 'post_title', 'ID'),
            // Script code is printed unescaped on every page, so only raw-HTML users may edit it
            'canEditCode' => current_user_can('unfiltered_html'),
        ])->render();
    }

    private function saveSection(string $section): void
    {
        check_ajax_referer("branding_{$section}_settings_nonce", 'nonce');

        $isCode = array_intersect(Branding::SECTIONS[$section], array_keys(Branding::SCRIPT_HOOKS)) !== [];

        if (! current_user_can('manage_options') || ($isCode && ! current_user_can('unfiltered_html'))) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }

        // The card posts its settings as one JSON object; Branding::saveSection sanitizes only this card's keys
        $input = json_decode(wp_unslash($_POST['settings'] ?? ''), true);
        Branding::saveSection($section, is_array($input) ? $input : []);

        wp_send_json_success([
            'message' => 'Settings saved successfully',
            // What was kept (empty rows dropped, values cleaned), so the card shows exactly that
            'settings' => array_intersect_key(Branding::get(), array_flip(Branding::SECTIONS[$section])),
        ]);
    }
}
