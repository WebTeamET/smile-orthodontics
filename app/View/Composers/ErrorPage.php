<?php

namespace App\View\Composers;

use App\Branding\Branding;
use Roots\Acorn\View\Composer;

/**
 * 404 page (Figma "Miscellaneous Pages / Mockups - 404 Error" 2:33908): photo, title, subtitle, optional
 * text and a button, all edited in Appearance → Branding → 404 Page (Branding::SECTIONS['error']).
 */
class ErrorPage extends Composer
{
    protected static $views = ['404'];

    public function with(): array
    {
        $branding = Branding::get();
        $buttonText = (string) $branding['error_button_text'];

        return [
            // The page's largest image (LCP): load right away. Alt text comes from the Media Library.
            'image' => Branding::image((int) $branding['error_image_id'], 'large', [
                'class' => 'error-page__img',
                'loading' => 'eager',
                'fetchpriority' => 'high',
                'decoding' => 'async',
                'sizes' => '(min-width: 993px) 550px, 100vw',
            ]),
            // The page's only heading, so it never goes empty.
            'title' => $branding['error_title'] ?: __('404 Error', 'sage'),
            'subtitle' => (string) $branding['error_subtitle'],
            'text' => (string) $branding['error_text'],
            // Empty button text = no button; an empty link goes to the home page.
            'button' => $buttonText === '' ? null : [
                'text' => $buttonText,
                'url' => Branding::href((string) $branding['error_button_url']) ?: home_url('/'),
            ],
        ];
    }
}
