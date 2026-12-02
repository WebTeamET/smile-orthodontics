{{--
  Blog page links (Figma "pagination 1" in 2:28434), under a Blue 1 line: Previous, numbered 40px
  circles (current page filled Blue 3), Next. Previous / Next are greyed out (Snow) when there is no
  such page. Phones: chevrons only. $pagination: App\View\Composers\BlogArchive::pagination().
--}}
<nav class="blog-pagination" aria-label="{{ __('Blog pages', 'sage') }}">
  @if ($pagination['prev'])
    <a
      href="{{ $pagination['prev'] }}"
      role="link"
      target="_self"
      aria-label="{{ __('Previous page', 'sage') }}"
      rel="prev"
      class="blog-pagination__step"
    >
      <x-icon-chevron-right class="blog-pagination__chevron blog-pagination__chevron--prev" />
      <span class="blog-pagination__step-text">{{ __('Previous', 'sage') }}</span>
    </a>
  @else
    <span class="blog-pagination__step is-disabled" aria-hidden="true">
      <x-icon-chevron-right class="blog-pagination__chevron blog-pagination__chevron--prev" />
      <span class="blog-pagination__step-text">{{ __('Previous', 'sage') }}</span>
    </span>
  @endif

  <ul class="blog-pagination__pages">
    @foreach ($pagination['pages'] as $page)
      <li>
        @if (! $page)
          <span class="blog-pagination__dots" aria-hidden="true">&hellip;</span>
        @elseif ($page['current'])
          <span class="blog-pagination__page is-current" aria-current="page">
            <span class="sr-only">{{ __('Page', 'sage') }}</span> {{ $page['number'] }}
          </span>
        @else
          <a
            href="{{ $page['url'] }}"
            role="link"
            target="_self"
            aria-label="{{ sprintf(__('Page %d', 'sage'), $page['number']) }}"
            class="blog-pagination__page"
          >{{ $page['number'] }}</a>
        @endif
      </li>
    @endforeach
  </ul>

  @if ($pagination['next'])
    <a
      href="{{ $pagination['next'] }}"
      role="link"
      target="_self"
      aria-label="{{ __('Next page', 'sage') }}"
      rel="next"
      class="blog-pagination__step"
    >
      <span class="blog-pagination__step-text">{{ __('Next', 'sage') }}</span>
      <x-icon-chevron-right class="blog-pagination__chevron" />
    </a>
  @else
    <span class="blog-pagination__step is-disabled" aria-hidden="true">
      <span class="blog-pagination__step-text">{{ __('Next', 'sage') }}</span>
      <x-icon-chevron-right class="blog-pagination__chevron" />
    </span>
  @endif
</nav>
