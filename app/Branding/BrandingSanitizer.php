<?php

namespace App\Branding;

/**
 * Cleans Appearance → Branding input before it is saved (see Branding::saveSection).
 * Text is stripped of HTML, URLs are validated, IDs are integers, and
 * repeater rows that aren't arrays are dropped (no PHP errors on bad input).
 */
class BrandingSanitizer
{
    public function __construct(
        private array $in,
        private array $defaults,
    ) {}

    public function sanitize(): array
    {
        return [
            'logo_id' => absint($this->in['logo_id'] ?? 0),

            'notice_enabled' => ! empty($this->in['notice_enabled']),
            'announcements' => $this->announcements(),
            'referral_text' => $this->text('referral_text'),
            'referral_url' => $this->url('referral_url'),
            'cta_text' => $this->text('cta_text'),
            'cta_url' => $this->url('cta_url'),
            'appointment_form_id' => absint($this->value('appointment_form_id')),
            'appointment_title' => $this->text('appointment_title'),
            'appointment_text' => str_replace("\r\n", "\n", sanitize_textarea_field((string) $this->value('appointment_text'))),
            'search_placeholder' => $this->text('search_placeholder'),

            // Browsers submit textarea line breaks as \r\n; store \n like the defaults.
            'trust_title' => str_replace("\r\n", "\n", sanitize_textarea_field((string) $this->value('trust_title'))),
            'trust_logos' => $this->trustLogos(),

            'instagram_title' => $this->text('instagram_title'),
            'instagram_url' => $this->url('instagram_url'),
            'instagram_images' => array_values(array_filter(array_map(
                'absint',
                (array) $this->value('instagram_images'),
            ))),
            'instagram_shortcode' => sanitize_text_field((string) $this->value('instagram_shortcode')),

            'offices' => $this->offices(),

            'copyright_text' => $this->text('copyright_text'),
            'credit_text' => $this->text('credit_text'),
            'credit_url' => $this->url('credit_url'),
            'social' => $this->social(),

            // Not in smileorthodontics.com: blog listing / search banners and the default card photo (attachment IDs).
            'blog_banner_id' => absint($this->value('blog_banner_id')),
            'blog_category_banner_id' => absint($this->value('blog_category_banner_id')),
            'blog_author_banner_id' => absint($this->value('blog_author_banner_id')),
            'search_banner_id' => absint($this->value('search_banner_id')),
            'blog_card_image_id' => absint($this->value('blog_card_image_id')),

            // Not in smileorthodontics.com: the 404 page.
            'error_image_id' => absint($this->value('error_image_id')),
            'error_title' => $this->text('error_title'),
            'error_subtitle' => $this->text('error_subtitle'),
            'error_text' => str_replace("\r\n", "\n", sanitize_textarea_field((string) $this->value('error_text'))),
            'error_button_text' => $this->text('error_button_text'),
            'error_button_url' => $this->url('error_button_url'),

            // Raw HTML on purpose (tracking snippets). Only users with unfiltered_html can save these (BrandingServiceProvider).
            'header_script' => (string) $this->value('header_script'),
            'body_script' => (string) $this->value('body_script'),
            'footer_script' => (string) $this->value('footer_script'),
        ];
    }

    /** Posted value, or the default when the field wasn't submitted. */
    private function value(string $key): mixed
    {
        return array_key_exists($key, $this->in) ? $this->in[$key] : $this->defaults[$key];
    }

    private function text(string $key): string
    {
        return sanitize_text_field((string) $this->value($key));
    }

    private function url(string $key): string
    {
        return esc_url_raw(trim((string) $this->value($key)));
    }

    /** Repeater rows: keep only array rows, in the order they were submitted. */
    private function rows(string $key): array
    {
        $value = $this->value($key);

        return is_array($value) ? array_values(array_filter($value, 'is_array')) : [];
    }

    /** Notice bar texts: plain text, empty lines dropped. */
    private function announcements(): array
    {
        $texts = array_map(
            static fn ($text) => sanitize_text_field((string) $text),
            (array) $this->value('announcements'),
        );

        return array_values(array_filter($texts, static fn (string $text) => $text !== ''));
    }

    private function trustLogos(): array
    {
        $logos = array_map(static fn (array $row) => [
            'id' => absint($row['id'] ?? 0),
            'url' => esc_url_raw((string) ($row['url'] ?? '')),
            // Optional logo height on phones (Figma sizes each logo separately); 0 = default 40px.
            'mobile_h' => min(80, absint($row['mobile_h'] ?? 0)),
        ], $this->rows('trust_logos'));

        return array_values(array_filter($logos, static fn (array $row) => $row['id'] > 0));
    }

    private function offices(): array
    {
        $offices = array_map(static fn (array $row) => [
            'name' => sanitize_text_field((string) ($row['name'] ?? '')),
            'address' => sanitize_text_field((string) ($row['address'] ?? '')),
            'url' => esc_url_raw((string) ($row['url'] ?? '')),
            // Not in smileorthodontics.com: where the address links to (e.g. a Google Maps share link).
            'map_url' => esc_url_raw(trim((string) ($row['map_url'] ?? ''))),
        ], $this->rows('offices'));

        return array_values(array_filter(
            $offices,
            static fn (array $row) => $row['name'] !== '' || $row['address'] !== '',
        ));
    }

    private function social(): array
    {
        $networks = array_keys(Branding::SOCIAL_NETWORKS);
        $posted = (array) $this->value('social');

        return array_combine($networks, array_map(static fn (string $network) => esc_url_raw(trim(
            (string) ($posted[$network] ?? ''),
        )), $networks));
    }
}
