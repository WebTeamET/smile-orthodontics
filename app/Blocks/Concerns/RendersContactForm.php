<?php

namespace App\Blocks\Concerns;

use App\Blocks\CommonContent;

/**
 * `formId` attribute: a Contact Form 7 form picked in the block sidebar (useForms() in
 * editor/shared.jsx). Used by common-content and full-bg-img-content.
 */
trait RendersContactForm
{
    /** The form's HTML, or '' when none is set, CF7 is off, or the form was deleted or unpublished. */
    protected static function contactForm(int $formId): string
    {
        if (
            ! $formId
            || ! shortcode_exists('contact-form-7')
            || get_post_type($formId) !== CommonContent::FORM_POST_TYPE
            || get_post_status($formId) !== 'publish'
        ) {
            return '';
        }

        return do_shortcode(sprintf('[contact-form-7 id="%d"]', $formId));
    }
}
