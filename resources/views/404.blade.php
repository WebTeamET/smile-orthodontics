{{--
  404 page (Figma "Miscellaneous Pages / Mockups - 404 Error" 2:33908): white header (no banner), then a
  550 × 400 photo and beside it the title, subtitle, optional text and a button. Everything is edited in
  Appearance → Branding → 404 Page. Data: App\View\Composers\ErrorPage.
--}}
@extends('layouts.app')

@section('content')
  <section class="error-page bg-white section-y" aria-labelledby="error-page-title">
    <div class="site-container error-page__inner">
      @if ($image)
        <div class="error-page__media">
          {!! $image !!}
        </div>
      @endif

      <div class="error-page__content">
        <div class="error-page__copy">
          <div class="error-page__heading">
            <h1 id="error-page-title" class="h2 section-title">{{ $title }}</h1>
            @if ($subtitle)
              <p class="section-subtitle">{{ $subtitle }}</p>
            @endif
          </div>

          @if ($text)
            <p class="error-page__text">{!! nl2br(e($text)) !!}</p>
          @endif
        </div>

        @if ($button)
          <div class="error-page__buttons">
            <a
              href="{{ $button['url'] }}"
              role="link"
              target="_self"
              aria-label="{{ $button['text'] }}"
              class="btn btn-primary"
            >
              {{ $button['text'] }}
            </a>
          </div>
        @endif
      </div>
    </div>
  </section>
@endsection
