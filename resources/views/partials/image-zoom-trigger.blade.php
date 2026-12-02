{{--
  Image block with "Expand on click": the image as a link to its full-size file that opens the
  image popup (App\Blocks\Core\ImageZoom, partials/image-zoom-dialog, resources/js/image-zoom.js).
  $image is the block's own <img> markup. The badge shows it can be enlarged.
--}}
<a class="image-zoom" href="{{ esc_url($src) }}" aria-label="{{ $label }}" aria-haspopup="dialog" data-image-zoom @if ($width) data-width="{{ $width }}" data-height="{{ $height }}" @endif>{!! $image !!}<span class="image-zoom__badge" aria-hidden="true"><x-icon-zoom-in class="image-zoom__icon" /></span></a>
