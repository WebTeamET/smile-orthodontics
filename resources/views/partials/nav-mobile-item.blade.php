{{-- Mobile accordion row: the title links to the page, the arrow opens the submenu. --}}
@php($panelId = 'mobile-sub-' . $item['id'])
<li class="mobile-menu__item" @if ($item['children']) data-accordion @if ($item['currentAncestor']) data-open-initially @endif @endif>
    @if ($item['label'] && $item['children'])
        {{-- Menu label ("#" link): the whole row is the submenu toggle. --}}
        <button type="button" class="mobile-menu__row mobile-menu__row--label" aria-expanded="false" aria-controls="{{ $panelId }}" data-accordion-toggle>
            <span class="mobile-menu__link">{{ $item['title'] }}</span>
            <span class="mobile-menu__toggle" aria-hidden="true">
                <x-icon-caret class="mobile-menu__caret size-20" />
            </span>
        </button>
    @else
        <div class="mobile-menu__row">
            @if ($item['label'])
                <span class="mobile-menu__link">{{ $item['title'] }}</span>
            @else
                <a
                    class="mobile-menu__link"
                    href="{{ $item['url'] }}"
                    @if ($item['target']) target="_blank" rel="noopener" @endif
                    @if ($item['current']) aria-current="page" @endif
                >{{ $item['title'] }}</a>
            @endif

            @if ($item['children'])
                <button type="button" class="mobile-menu__toggle" aria-expanded="false" aria-controls="{{ $panelId }}" data-accordion-toggle>
                    <x-icon-caret class="mobile-menu__caret size-20" />
                    <span class="sr-only">{{ sprintf(__('%s submenu', 'radicle'), $item['title']) }}</span>
                </button>
            @endif
        </div>
    @endif

    @if ($item['children'])
        <ul class="mobile-menu__sub" id="{{ $panelId }}" hidden data-accordion-panel>
            @foreach ($item['children'] as $child)
                <li>
                    <a
                        class="mobile-menu__sub-link"
                        href="{{ $child['url'] }}"
                        @if ($child['target']) target="_blank" rel="noopener" @endif
                        @if ($child['current']) aria-current="page" @endif
                    >{{ $child['title'] }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</li>
