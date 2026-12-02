{{-- Desktop menu item. Dropdown opens on hover and on keyboard focus (focus-within). --}}
@php($active = $item['current'] || $item['currentAncestor'])
<li class="site-nav__item {{ $item['children'] ? 'has-dropdown' : '' }}" @if ($item['children']) data-dropdown @endif>
    @if ($item['label'] && $item['children'])
        {{-- Menu label ("#" link): a button, so it stays focusable and opens the dropdown without leaving the page. --}}
        <button
            type="button"
            class="site-nav__link {{ $active ? 'is-active' : '' }}"
            aria-haspopup="true"
            aria-expanded="false"
        >{{ $item['title'] }}</button>
    @elseif ($item['label'])
        <span class="site-nav__link {{ $active ? 'is-active' : '' }}">{{ $item['title'] }}</span>
    @else
        <a
            class="site-nav__link {{ $active ? 'is-active' : '' }}"
            href="{{ $item['url'] }}"
            @if ($item['target']) target="_blank" rel="noopener" @endif
            @if ($item['current']) aria-current="page" @endif
            @if ($item['children']) aria-haspopup="true" aria-expanded="false" @endif
        >{{ $item['title'] }}</a>
    @endif

    @if ($item['children'])
        <div class="site-nav__dropdown">
            <ul class="site-nav__dropdown-list">
                @foreach ($item['children'] as $child)
                    <li>
                        <a
                            class="site-nav__dropdown-link {{ $child['current'] ? 'is-active' : '' }}"
                            href="{{ $child['url'] }}"
                            @if ($child['target']) target="_blank" rel="noopener" @endif
                            @if ($child['current']) aria-current="page" @endif
                        >{{ $child['title'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</li>
