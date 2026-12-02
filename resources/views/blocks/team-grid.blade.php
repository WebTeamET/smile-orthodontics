{{--
  Team grid (radicle/team-grid). Figma: Meet Our Team "Section 2" (2:5821).
  Cards = Team Members posts; "Learn More" goes to each member's page (single-team_member.blade.php).
  Editor: resources/js/editor/team-grid.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($uid = wp_unique_id('team-'))

<section class="team-grid section-y {{ $className }}" @if ($title) aria-labelledby="{{ $uid }}-title" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'team-grid__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container team-grid__inner">
        <div class="team-grid__copy" data-fade-up>
            @if ($title || $subtitle)
                <div class="flex flex-col gap-10">
                    @if ($title)
                        <h2 class="section-title team-grid__title" id="{{ $uid }}-title">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($subtitle)
                        <p class="section-subtitle team-grid__subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                    @endif
                </div>
            @endif
            @if ($content)
                <p class="team-grid__text">{!! wp_kses($content, $rich) !!}</p>
            @endif
        </div>

        @if ($members)
            <ul class="team-grid__list">
                @foreach ($members as $m)
                    <li class="team-grid__card">
                        @if ($m['imageId'])
                            {!! wp_get_attachment_image($m['imageId'], 'medium_large', false, [
                                'class' => 'team-grid__img',
                                'alt' => '',
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'sizes' => '(min-width: 1200px) 270px, (min-width: 769px) 30vw, 90vw',
                            ]) !!}
                        @endif
                        <div class="team-grid__info">
                            <h3 class="team-grid__name">{{ $m['name'] }}</h3>
                            @if ($m['role'])
                                <p class="team-grid__role">{!! wp_kses($m['role'], ['br' => []]) !!}</p>
                            @endif
                        </div>
                        @if ($buttonText)
                            <a class="btn btn-primary" href="{{ $m['url'] }}">
                                {{ wp_strip_all_tags($buttonText) }}
                                <span class="sr-only">{{ sprintf(__('about %s', 'radicle'), $m['name']) }}</span>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
