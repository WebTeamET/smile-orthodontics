{{--
  Blog post (Figma "Footer Page - Ortho 101 - Blog - Single Post" 2:28891): Back to Blog Page,
  then a 1000px column with the featured image, the title, the date and category line and the
  post content, then Previous / Next Post. Data: Post (title, pagination) and SinglePost composers.
--}}
<article @php(post_class('blog-single h-entry bg-white section-y'))>
  <div class="site-container blog-single__inner">
    <div class="blog-single__top">
      <a
        href="{{ $blogUrl }}"
        role="link"
        target="_self"
        aria-label="{{ __('Back to Blog Page', 'sage') }}"
        class="btn btn-outline"
      >
        {{ __('Back to Blog Page', 'sage') }}
      </a>
    </div>

    <div class="blog-single__column">
      @if ($image)
        <div class="blog-single__media">
          {!! $image !!}
        </div>
      @endif

      <div class="blog-single__header">
        <h1 class="blog-single__title p-name">{!! $titleHtml !!}</h1>

        <ul class="blog-single__meta">
          <li class="blog-single__meta-item">
            <img
              src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/calendar.svg') }}"
              width="28"
              height="28"
              alt="{{ __('Date published', 'sage') }}"
              loading="lazy"
              decoding="async"
              class="blog-single__meta-icon"
            {{-- No space before the date: the icon is inline, a space would widen the gap. --}}
            ><time class="dt-published" datetime="{{ $dateIso }}">{{ $date }}</time>
          </li>

          @if ($categories)
            <li class="blog-single__meta-item">
              <img
                src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/tag.svg') }}"
                width="28"
                height="28"
                alt="{{ __('Category', 'sage') }}"
                loading="lazy"
                decoding="async"
                class="blog-single__meta-icon"
              {{-- No space before the names: the icon is inline. --}}
              ><span class="blog-single__categories">@foreach ($categories as $category)<a
                    href="{{ $category['url'] }}"
                    role="link"
                    target="_self"
                    aria-label="{{ sprintf(__('More posts in %s', 'sage'), $category['name']) }}"
                    class="blog-single__category p-category"
                  >{{ $category['name'] }}</a>@if (! $loop->last),@endif
                @endforeach
              </span>
            </li>
          @endif
        </ul>
      </div>

      <div class="blog-single__content e-content">
        @php(the_content())
      </div>

      @if ($pagination())
        <nav class="page-nav" aria-label="{{ __('Page', 'sage') }}">
          {!! $pagination !!}
        </nav>
      @endif
    </div>

    @if ($previousPost || $nextPost)
      <nav class="blog-single__pager" aria-label="{{ __('Posts', 'sage') }}">
        @if ($previousPost)
          <a
            href="{{ $previousPost['url'] }}"
            role="link"
            target="_self"
            aria-label="{{ sprintf(__('Previous Post: %s', 'sage'), $previousPost['title']) }}"
            rel="prev"
            class="btn btn-outline"
          >
            {{ __('Previous Post', 'sage') }}
          </a>
        @endif

        @if ($nextPost)
          <a
            href="{{ $nextPost['url'] }}"
            role="link"
            target="_self"
            aria-label="{{ sprintf(__('Next Post: %s', 'sage'), $nextPost['title']) }}"
            rel="next"
            class="btn btn-primary blog-single__next"
          >
            {{ __('Next Post', 'sage') }}
          </a>
        @endif
      </nav>
    @endif
  </div>
</article>
