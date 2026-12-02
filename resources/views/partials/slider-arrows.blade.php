{{--
  Round prev/next buttons for a [data-cards-slider] (resources/js/slider.js).
  @param string $class  extra wrapper classes (spacing / when to hide)
--}}
<div class="slider-arrows {{ $class ?? '' }}">
    <button type="button" class="slider-arrow" data-slider-prev aria-label="{{ __('Previous', 'radicle') }}">
        <x-icon-arrow-left class="slider-arrow__icon" />
    </button>
    <button type="button" class="slider-arrow slider-arrow--next" data-slider-next aria-label="{{ __('Next', 'radicle') }}">
        <x-icon-arrow-left class="slider-arrow__icon" />
    </button>
</div>
