{{--
  Long text section (radicle/text-content). Figma: Privacy Policy (2:33184).
  $content = the inner core heading / paragraph / list blocks (saved HTML).
  Editor: resources/js/editor/text-content.block.jsx.
--}}
<section class="text-content text-content--{{ $background }} section-y {{ $className }}">
    <div class="site-container">
        <div class="text-content__body">
            {!! $content !!}
        </div>
    </div>
</section>
