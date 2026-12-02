{{--
  "Request An Appointment" popup. Layout follows the old live site's "Consultation Request" modal
  (Scope doc, header "[Request An Appointment] Button"): title in a tab on the top edge, labels beside
  the fields on desktop, centred submit. Colours are the new site's.
  Content: Appearance → Branding → Header Settings → Appointment Popup (App\View\Composers\AppointmentModal).
  Opened by [data-appointment-open] (header buttons) or any link to #appointment (resources/js/appointment-modal.js).
  Nothing is printed when no form is chosen, so those links fall back to their own page.
--}}
@if ($form)
    <dialog class="appointment-modal" id="appointment" aria-labelledby="appointment-title" data-appointment-modal>
        {{-- Stays in view while the body scrolls, so Close is always reachable on phones. --}}
        <div class="appointment-modal__header">
            <h2 class="appointment-modal__title" id="appointment-title">{{ $title ?: __('Request An Appointment', 'sage') }}</h2>

            <button type="button" class="appointment-modal__close" data-appointment-close>
                <x-icon-close class="size-16" />
                <span class="sr-only">{{ __('Close', 'sage') }}</span>
            </button>
        </div>

        <div class="appointment-modal__body">
            @if ($text)
                <div class="appointment-modal__text">{!! wpautop(esc_html($text)) !!}</div>
            @endif

            <div class="appointment-modal__form">
                {!! $form !!}
            </div>
        </div>
    </dialog>
@endif
