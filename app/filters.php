<?php

/**
 * Theme filters.
 */

namespace App;

use App\Branding\Branding;
use App\Support\Blog;
use App\Support\HeroDetector;
use App\Support\RetinaImage;

/**
 * `has-hero` when the page starts with the Hero block: the header
 * overlays it and the page skips the header spacer (same as smileorthodontics.com).
 *
 * @return array
 */
add_filter('body_class', function (array $classes): array {
    if (HeroDetector::pageStartsWithHero()) {
        $classes[] = 'has-hero';
    }

    return $classes;
});

/**
 * Blog listings (index.blade.php): 12 posts per page, and the Posts page's category filter and
 * search (?category=…&q=…). See App\Support\Blog.
 */
add_action('pre_get_posts', [Blog::class, 'adjustQuery']);

/**
 * The blog search sets `s` on the Posts page query; keep its words out of the header's site search
 * field (partials/search-form), which should only show the words of a real site search.
 */
add_filter('get_search_query', fn ($query) => is_search() ? $query : '');

/**
 * Contact Form 7: no automatic <p>/<br> around fields (the Common Content block's
 * form layout is the .cf7-grid markup, same as smileorthodontics.com).
 */
add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * Contact Form 7: the form's own "failed to send" message on the <form> (data-failed-message), for
 * resources/js/form-feedback.js to show if a form never gets as far as sending (reCAPTCHA stalled).
 */
add_filter('wpcf7_form_additional_atts', function (array $atts): array {
    $atts['data-failed-message'] = wpcf7_get_message('mail_sent_ng')
        ?: __('There was an error trying to send your message. Please try again later.', 'sage');

    return $atts;
});

/**
 * Contact Form 7: US phone numbers for tel fields with the `us-phone` option, e.g.
 * [tel* phone us-phone] in the Request An Appointment form (App\Seed\FormSeeder::FORM).
 * CF7's own tel check only wants 6–15 digits, so "123456" would pass. This one wants a 10-digit
 * North American number in any usual format (401-555-0123, (401) 555-0123, 401.555.0123,
 * +1 401 555 0123) with a real area code and exchange (neither starts with 0 or 1).
 * The error text is the form's own "invalid telephone number" message (CF7 → form → Messages), so
 * CF7's check while typing and this one on submit show the same words.
 */
$usPhone = function ($result, $tag) {
    if (! $tag->has_option('us-phone')) {
        return $result;
    }

    $submission = \WPCF7_Submission::get_instance();
    $value = trim((string) ($submission?->get_posted_data($tag->name) ?? ''));
    if ($value === '') {
        return $result; // empty: CF7's "required" check covers it
    }

    $digits = preg_replace('/\D+/', '', $value);
    if (strlen($digits) === 11 && $digits[0] === '1') {
        $digits = substr($digits, 1); // leading country code 1 / +1
    }

    if (! preg_match('/^[2-9]\d{2}[2-9]\d{6}$/', $digits)) {
        // Replaces CF7's own error for this field (e.g. "123"), so only one message shows.
        $result->invalidate($tag, wpcf7_get_message('invalid_tel')
            ?: __('Please enter a valid phone number.', 'sage'));
    }

    return $result;
};
add_filter('wpcf7_validate_tel', $usPhone, 20, 2);
add_filter('wpcf7_validate_tel*', $usPhone, 20, 2);

/**
 * The same check while typing (client QA 2026-11-30: "non-phone no. number chains are allowed";
 * CF7's own instant check passes up to 15 digits). `us-phone` fields get the `us-phone` class and
 * the error text, and resources/js/phone-fields.js shows that error as soon as an 11th digit is typed
 * (12th after a leading 1), or when the visitor leaves the field with an invalid number.
 */
add_filter('wpcf7_form_tag', function ($tag) {
    $options = (array) ($tag['options'] ?? []);
    if (($tag['basetype'] ?? '') !== 'tel' || ! in_array('us-phone', $options, true)) {
        return $tag;
    }

    $tag['options'] = [...$options, 'class:us-phone'];

    return $tag;
});

add_filter('wpcf7_form_elements', function (string $html): string {
    if (! str_contains($html, 'us-phone')) {
        return $html;
    }

    $message = wpcf7_get_message('invalid_tel') ?: __('Please enter a valid phone number.', 'sage');
    $tags = new \WP_HTML_Tag_Processor($html);
    while ($tags->next_tag(['tag_name' => 'INPUT', 'class_name' => 'us-phone'])) {
        $tags->set_attribute('data-us-phone-error', $message);
    }

    return $tags->get_updated_html();
});

/**
 * Contact Form 7: US ZIP codes. Every text field with `autocomplete:postal-code` (e.g.
 * [text* zip-code autocomplete:postal-code] in the Apply For Funding form) takes only 5 digits:
 * maxlength 5, the `us-zip` class (resources/js/zip-fields.js lets only digits be typed), the
 * number keypad on phones, and a 5-digit check on submit, which doesn't rely on the JS.
 * Keyed off the autocomplete option so existing forms need no edit; ZIP+4 isn't accepted.
 */
add_filter('wpcf7_form_tag', function ($tag) {
    $options = (array) ($tag['options'] ?? []);
    if (($tag['basetype'] ?? '') !== 'text' || ! in_array('autocomplete:postal-code', $options, true)) {
        return $tag;
    }

    $options = array_filter($options, fn ($option) => ! str_starts_with($option, 'maxlength:'));
    $tag['options'] = [...$options, 'maxlength:5', 'class:us-zip'];

    return $tag;
});

add_filter('wpcf7_form_elements', function (string $html): string {
    if (! str_contains($html, 'us-zip')) {
        return $html;
    }

    $tags = new \WP_HTML_Tag_Processor($html);
    while ($tags->next_tag(['tag_name' => 'INPUT', 'class_name' => 'us-zip'])) {
        $tags->set_attribute('inputmode', 'numeric'); // number keypad on phones
    }

    return $tags->get_updated_html();
});

$usZip = function ($result, $tag) {
    if (! in_array('us-zip', explode(' ', (string) $tag->get_class_option()), true)) {
        return $result;
    }

    $submission = \WPCF7_Submission::get_instance();
    $value = trim((string) ($submission?->get_posted_data($tag->name) ?? ''));
    if ($value === '') {
        return $result; // empty: CF7's "required" check covers it
    }

    if (! preg_match('/^\d{5}$/', $value)) {
        $result->invalidate($tag, __('Please enter a valid 5-digit ZIP code.', 'sage'));
    }

    return $result;
};
add_filter('wpcf7_validate_text', $usZip, 20, 2);
add_filter('wpcf7_validate_text*', $usZip, 20, 2);

/**
 * Contact Form 7: a field required only for a minor. `required-if-minor:{date field}` makes a text
 * field required when that date of birth is less than 18 years ago, e.g.
 * [text guardian-name required-if-minor:dob]. Checked on submit; with no valid date the date field
 * reports its own error. No form uses it since 2026-11-30 (client QA): the Doctor Referral Form's
 * Parent/Guardian's Name* is now always required, because an empty one wasn't highlighted.
 */
add_filter('wpcf7_validate_text', function ($result, $tag) {
    $dobField = $tag->get_option('required-if-minor', '[-0-9a-zA-Z_]+', true);
    if (! $dobField) {
        return $result;
    }

    $submission = \WPCF7_Submission::get_instance();
    if (trim((string) ($submission?->get_posted_data($tag->name) ?? '')) !== '') {
        return $result;
    }

    // CF7 date fields post Y-m-d.
    $dob = \DateTimeImmutable::createFromFormat('!Y-m-d', (string) ($submission?->get_posted_data($dobField) ?? ''), wp_timezone());
    if ($dob && $dob->diff(new \DateTimeImmutable('today', wp_timezone()))->y < 18) {
        $result->invalidate($tag, __('Please fill out this field (required for a patient under 18).', 'sage'));
    }

    return $result;
}, 20, 2);

/**
 * Site-path links typed into radicle/* block text (<a href="/technology/">) point at the WordPress
 * home, as block buttons already do (Branding::href). Only matters when WordPress lives in a
 * sub-folder (local XAMPP: /ts/smileorthodontics/web); on a root install it changes nothing.
 */
add_filter('render_block', function (string $html, array $block): string {
    $home = untrailingslashit(home_url());
    $folder = trim((string) wp_parse_url($home, PHP_URL_PATH), '/');
    if ($folder === '' || ! str_starts_with($block['blockName'] ?? '', 'radicle/')) {
        return $html;
    }

    // href="/x", but not protocol-relative href="//host" or a path already under the sub-folder.
    return preg_replace('#href="/(?!/|'.preg_quote($folder, '#').'/)#', 'href="'.$home.'/', $html);
}, 10, 2);

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Version Media Library image URLs with the file's modified time (?v=…). A file replaced in
 * place (the FAQ / section textures swapped for the full-size Figma originals) keeps its URL, so
 * browsers kept showing their cached, blurry copy. Only the src changes; srcset entries don't.
 */
add_filter('wp_get_attachment_image_src', function ($image, $id) {
    if (! is_array($image) || empty($image[0])) {
        return $image;
    }

    $file = get_attached_file($id);
    $time = $file ? @filemtime($file) : false;
    if ($time) {
        $image[0] = add_query_arg('v', $time, $image[0]);
    }

    return $image;
}, 10, 2);

/**
 * Branding logo, sharp on every screen (client QA 2026-11-30, "please pull logo again. it's
 * pixelated"). Branding → Logo is the 141 × 80 logo.png, pixel-exact on standard screens, but
 * enlarged (soft) on 1.25x–3x screens; the full-size WebP shrunk by the browser looked softer on
 * standard screens. So the logo keeps logo.png for 1x and gets a density srcset with its hand-made
 * `logo@2x.png` (Figma's original scaled to 282px, next to it in uploads; see RetinaImage).
 */
add_filter('wp_get_attachment_image_attributes', function (array $attr, $attachment): array {
    $logo = (int) (Branding::get()['logo_id'] ?? 0);
    if (! $logo || (int) $attachment->ID !== $logo || empty($attr['src']) || ! ($copies = RetinaImage::copies($logo))) {
        return $attr;
    }

    $sources = ["{$attr['src']} 1x"];
    foreach ($copies as $density => $url) {
        $sources[] = "{$url} {$density}";
    }
    $attr['srcset'] = implode(', ', $sources);
    unset($attr['sizes']); // a density srcset takes no sizes

    return $attr;
}, 10, 2);

/**
 * Settings → Discussion → "Allow people to submit comments on new posts" is always off (client
 * request, 2026-11-27). The theme never shows comments, so open comments would only let spam in
 * through wp-comments-post.php. Locked in code so it holds on every environment the theme is
 * deployed to; the checkbox shows unticked and ticking it has no effect.
 */
add_filter('pre_option_default_comment_status', fn () => 'closed');

/**
 * PageSpeed (2026-11-27): print these plugin scripts as inert placeholders (`type="text/plain"`,
 * `data-src`); resources/js/deferred-scripts.js loads them when they're needed: reCAPTCHA when a
 * visitor starts using a form or opens the appointment popup, the Instagram feed (Spotlight +
 * React) when the footer comes near. They ran on every page view and were most of the
 * main-thread blocking time. Only the <script src> element changes; inline data scripts
 * (wpcf7_recaptcha, SliCommonL10n) still run as before.
 */
add_filter('script_loader_tag', function (string $tag, string $handle): string {
    $groups = [
        'google-recaptcha' => 'recaptcha',
        'wpcf7-recaptcha' => 'recaptcha',
        'sli-runtime' => 'instagram',
        'sli-common-vendors' => 'instagram',
        'sli-common' => 'instagram',
        'sli-feed' => 'instagram',
        'sli-front' => 'instagram',
    ];

    // WordPress's React is only used by the feed on the front end.
    if (wp_script_is('sli-front', 'enqueued')) {
        $groups += ['react' => 'instagram', 'react-dom' => 'instagram'];
    }

    if (is_admin() || ! isset($groups[$handle])) {
        return $tag;
    }

    return preg_replace(
        '#<script(?=[^>]*\bid=["\']'.preg_quote($handle, '#').'-js["\'])([^>]*?)\ssrc=(["\'])#',
        '<script type="text/plain" data-defer-group="'.$groups[$handle].'"$1 data-src=$2',
        $tag,
        1
    );
}, 10, 2);

/**
 * The Instagram feed's stylesheets load without blocking the first paint. They used to print in
 * the footer; since on-demand block CSS is on, WordPress moves late styles into the <head>, where
 * they'd block rendering. They only style the feed, which draws later (see deferred-scripts.js).
 */
add_filter('style_loader_tag', function (string $tag, string $handle): string {
    if (is_admin() || ! str_starts_with($handle, 'sli-')) {
        return $tag;
    }

    return preg_replace('#\smedia=([\'"])all\1#', ' media="print" onload="this.media=\'all\'"', $tag, 1);
}, 10, 2);
