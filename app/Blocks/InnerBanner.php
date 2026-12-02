<?php

namespace App\Blocks;

/**
 * radicle/inner-banner: top banner of inner pages (Figma "Header - IP", e.g. Inner Page - About Us
 * 2:5541). Photo with a dark overlay, blue bar and the page title (H1). Placed first on a page it
 * sits under the see-through header (see App\Support\HeroDetector).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class InnerBanner
{
    public static function attributes(): array
    {
        return [
            // Empty = the page's own title.
            'title' => ['type' => 'string', 'default' => ''],
            // Default: the seeded reception photo (Figma About Us banner); change per page.
            'imageId' => [
                'type' => 'number',
                'default' => (int) (((array) get_option(Hero::SEED_OPTION, []))['inner_banner_about'] ?? 0),
            ],
            // Dark overlay over the photo, in % (Figma: 55).
            'overlay' => ['type' => 'number', 'default' => 55],
            // Phones: which part of the photo stays in view (0 left – 100 right).
            'mobileFocus' => ['type' => 'number', 'default' => 50],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $title = trim((string) $a['title']) !== '' ? $a['title'] : esc_html(get_the_title());

        return view('blocks.inner-banner', [
            'title' => $title,
            'imageId' => (int) $a['imageId'],
            'overlay' => max(0, min(90, (int) $a['overlay'])) / 100,
            'mobileFocus' => max(0, min(100, (int) $a['mobileFocus'])),
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
