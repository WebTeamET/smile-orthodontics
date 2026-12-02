{{--
  Blog post card (Figma "Card" in 2:28434): photo, title, date and categories, a 3-line excerpt and
  Read More. Posts with no photo show the logo on Blue 1. $card: App\View\Composers\BlogArchive::cards().
  $showMeta = false (search results, Figma 2:33633): no date / category row, 4-line excerpt.
--}}
<article class="card blog-card">
  {{-- Mouse shortcut only: the title link below is the same link for keyboard and screen readers. --}}
  <a
    href="{{ $card['url'] }}"
    role="link"
    target="_self"
    aria-label="{{ $card['label'] }}"
    aria-hidden="true"
    tabindex="-1"
    class="blog-card__media"
  >
    @if ($card['image'])
      {!! $card['image'] !!}
    @else
      <span class="blog-card__placeholder">{!! $card['logo'] !!}</span>
    @endif
  </a>

  <h2 class="blog-card__title">
    <a
      href="{{ $card['url'] }}"
      role="link"
      target="_self"
      aria-label="{{ $card['label'] }}"
    >{!! $card['title'] !!}</a>
  </h2>

  @if ($showMeta)
    <ul class="blog-card__meta">
      <li class="blog-card__meta-item">
        <img
          src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/calendar.svg') }}"
          width="28"
          height="28"
          alt="{{ __('Date published', 'sage') }}"
          loading="lazy"
          decoding="async"
          class="blog-card__icon"
        {{-- No space before the date: the icon is inline, a space would widen the gap. --}}
        ><time datetime="{{ $card['dateIso'] }}">{{ $card['date'] }}</time>
      </li>

      @if ($card['categories'])
        <li class="blog-card__meta-item">
          <img
            src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/tag.svg') }}"
            width="28"
            height="28"
            alt="{{ __('Category', 'sage') }}"
            loading="lazy"
            decoding="async"
            class="blog-card__icon"
          {{-- No space before the names: the icon is inline, a space would widen the gap. --}}
          ><span class="blog-card__categories">@foreach ($card['categories'] as $category)<a
                href="{{ $category['url'] }}"
                role="link"
                target="_self"
                aria-label="{{ sprintf(__('More posts in %s', 'sage'), $category['name']) }}"
                class="blog-card__category"
              >{{ $category['name'] }}</a>@if (! $loop->last),@endif
            @endforeach
          </span>
        </li>
      @endif
    </ul>
  @endif

  @if ($card['excerpt'])
    <p class="blog-card__excerpt">{{ $card['excerpt'] }}</p>
  @endif

  <a
    href="{{ $card['url'] }}"
    role="link"
    target="_self"
    aria-label="{{ sprintf(__('Read more: %s', 'sage'), $card['label']) }}"
    class="btn btn-primary blog-card__more"
  >
    {{ __('Read More', 'sage') }}
  </a>
</article>
