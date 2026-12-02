{{--
  Team member page (Figma: "Inner Page - About Us - Meet Our Team (Member Landing Page)" 2:5977).
  Banner = the Meet Our Team page's inner banner (same photo + title), then the member section:
  Back to Members · photo + name, role, bio · Previous / Next (team grid order).
--}}
@extends('layouts.app')

@section('content')
    @while (have_posts()) @php(the_post())
        @php($member = get_post())
        @php([$prev, $next] = \App\PostTypes\TeamMember::neighbours($member))
        @php($listing = get_page_by_path(\App\PostTypes\TeamMember::PARENT_PATH))
        @php($banner = collect($listing ? parse_blocks($listing->post_content) : [])->firstWhere('blockName', 'radicle/inner-banner'))
        @php($role = \App\PostTypes\TeamMember::roleLine($member))

        {!! render_block([
            'blockName' => 'radicle/inner-banner',
            'attrs' => array_merge($banner['attrs'] ?? [], ['title' => $listing ? esc_html(get_the_title($listing)) : __('Meet Our Team', 'radicle')]),
            'innerBlocks' => [],
            'innerHTML' => '',
            'innerContent' => [],
        ]) !!}

        <section class="team-member section-y" aria-labelledby="team-member-name">
            <div class="site-container team-member__inner">
                <div class="team-member__top">
                    <a class="btn btn-primary" href="{{ \App\PostTypes\TeamMember::listingUrl() }}">{{ __('Back to Members', 'radicle') }}</a>
                </div>

                <div class="team-member__body">
                    @if (has_post_thumbnail())
                        <div class="team-member__media" data-fade-up="self">
                            {!! get_the_post_thumbnail(null, 'large', [
                                'class' => 'team-member__img',
                                'alt' => '',
                                'decoding' => 'async',
                                'sizes' => '(min-width: 1024px) 620px, 100vw',
                            ]) !!}
                        </div>
                    @endif

                    <div class="team-member__content" data-fade-up>
                        <div class="flex flex-col gap-10">
                            <h2 class="section-title" id="team-member-name">{!! get_the_title() !!}</h2>
                            @if ($role)
                                <p class="section-subtitle">{{ $role }}</p>
                            @endif
                        </div>
                        <div class="team-member__bio">
                            @php(the_content())
                        </div>
                    </div>
                </div>

                @if ($prev || $next)
                    <nav class="team-member__pager" aria-label="{{ __('Team members', 'radicle') }}">
                        @if ($prev)
                            <a class="btn btn-outline" href="{{ get_permalink($prev) }}" rel="prev">
                                {{ __('Previous', 'radicle') }}<span class="sr-only">: {{ get_the_title($prev) }}</span>
                            </a>
                        @endif
                        @if ($next)
                            <a class="btn btn-primary team-member__next" href="{{ get_permalink($next) }}" rel="next">
                                {{ __('Next', 'radicle') }}<span class="sr-only">: {{ get_the_title($next) }}</span>
                            </a>
                        @endif
                    </nav>
                @endif
            </div>
        </section>
    @endwhile
@endsection
