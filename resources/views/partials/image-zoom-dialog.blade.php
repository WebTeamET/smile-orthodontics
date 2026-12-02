{{--
  Image popup for Image blocks with "Expand on click" (App\Blocks\Core\ImageZoom). Empty until
  resources/js/image-zoom.js puts the clicked image in the frame. The hint shows only when the
  image is wider than the screen (phones).
--}}
<dialog class="image-zoom-dialog" aria-label="{{ __('Enlarged image', 'sage') }}" data-image-zoom-dialog>
    <button type="button" class="image-zoom-dialog__close" autofocus data-image-zoom-close>
        <x-icon-close class="size-16" />
        <span class="sr-only">{{ __('Close', 'sage') }}</span>
    </button>

    <div class="image-zoom-dialog__frame" data-image-zoom-frame></div>

    <p class="image-zoom-dialog__hint" aria-hidden="true">{{ __('Swipe sideways to see the whole image', 'sage') }}</p>
</dialog>
