{{--
  Blog listing (Figma "Footer Page - Ortho 101 - Blog" 2:28434): inner banner, then on the Posts page
  only the category filter (left) and search (right), the cards (3 per row) and the page links under
  a Blue 1 line. Category / tag / author / date archives use the same layout without the filter and
  search. The site search results (Figma "Mockups - Search Results" 2:33633) use it too: search field
  only (right), cards without the date / category row, 55px gaps instead of 40.
  Data: App\View\Composers\BlogArchive; blog filter and search: App\Support\Blog.
--}}
{!! $banner !!}

<section @class(['blog-archive bg-white section-y', 'blog-archive--search' => $isSearch]) aria-label="{{ $isSearch ? __('Search results', 'sage') : __('Blog posts', 'sage') }}">
  <div class="site-container">
    @if ($hasFilter || $searchForm)
      <div class="blog-archive__tools">
        @if ($hasFilter)
          {{-- Category filter: a dropdown of links (works without JavaScript; blog-filter.js closes it on outside click / Escape). --}}
          <details class="blog-filter" data-blog-filter>
            <summary class="blog-filter__toggle">
              <span class="blog-filter__toggle-inner">
                <x-icon-filter class="blog-filter__icon" />
                <span class="blog-filter__label">{{ __('Filter by', 'sage') }} <strong>{{ $filterLabel }}</strong></span>
                <x-icon-caret class="blog-filter__caret" />
              </span>
            </summary>

            <div class="blog-filter__panel">
              <ul class="blog-filter__list">
                @foreach ($filterOptions as $option)
                  <li>
                    <a
                      href="{{ $option['url'] }}"
                      role="link"
                      target="_self"
                      aria-label="{{ sprintf(__('Show %s posts', 'sage'), $option['name']) }}"
                      class="blog-filter__option"
                      @if ($option['current']) aria-current="true" @endif
                    >{{ $option['name'] }}</a>
                  </li>
                @endforeach
              </ul>
            </div>
          </details>
        @endif

        @if ($searchForm)
          <form class="blog-search" role="search" method="get" action="{{ $searchForm['action'] }}">
            <button
              type="submit"
              aria-label="{{ $searchForm['label'] }}"
              class="blog-search__submit"
            >
              <x-icon-search class="blog-search__icon" />
            </button>
            <label class="sr-only" for="blog-search-input">{{ $searchForm['label'] }}</label>
            <input
              id="blog-search-input"
              class="blog-search__input"
              type="search"
              name="{{ $searchForm['name'] }}"
              value="{{ $searchForm['value'] }}"
              placeholder="{{ __('Search', 'sage') }}"
            >
            @foreach ($searchForm['hidden'] as $name => $value)
              <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
          </form>
        @endif
      </div>
    @endif

    @if ($cards)
      <div class="blog-archive__grid" data-fade-up>
        @foreach ($cards as $card)
          @include('partials.blog-card', ['card' => $card, 'showMeta' => $showMeta])
        @endforeach
      </div>
    @else
      <div class="blog-archive__empty">
        <h3>{{ $empty['message'] }}</h3>
        @if ($empty['link'])
          <a
            href="{{ $empty['link']['url'] }}"
            role="link"
            target="_self"
            aria-label="{{ $empty['link']['text'] }}"
            class="btn btn-primary"
          >
            {{ $empty['link']['text'] }}
          </a>
        @endif
      </div>
    @endif

    @if ($pagination)
      @include('partials.blog-pagination', ['pagination' => $pagination])
    @endif
  </div>
</section>
