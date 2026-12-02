<?php

namespace App\View\Composers;

use App\Blocks\CommonContent;
use App\Branding\Branding;
use Roots\Acorn\View\Composer;

/**
 * "Request An Appointment" popup: the Contact Form 7 form, title and intro chosen in
 * Appearance → Branding → Header Settings → Appointment Popup.
 */
class AppointmentModal extends Composer
{
    protected static $views = ['partials.appointment-modal'];

    public function with(): array
    {
        $branding = Branding::get();

        return [
            'form' => $this->form((int) $branding['appointment_form_id']),
            'title' => $branding['appointment_title'],
            'text' => $branding['appointment_text'],
        ];
    }

    /** Same checks as the Common Content block: a deleted or draft form renders nothing (no popup). */
    private function form(int $id): string
    {
        if (
            ! $id
            || ! shortcode_exists('contact-form-7')
            || get_post_type($id) !== CommonContent::FORM_POST_TYPE
            || get_post_status($id) !== 'publish'
        ) {
            return '';
        }

        return do_shortcode(sprintf('[contact-form-7 id="%d" html_class="appointment-modal__cf7"]', $id));
    }
}
