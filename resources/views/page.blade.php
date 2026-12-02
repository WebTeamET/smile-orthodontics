@extends('layouts.app')

@section('content')
    @while (have_posts()) @php(the_post())
        @if ($isSectionPage)
            {{-- Section pages: each block is full width and sets its own container. --}}
            @php(the_content())
        @else
            {{-- Default template (Figma 2:33941): title + content in a 912px column (App\View\Composers\Page). --}}
            <div class="default-page section-y">
                <div class="site-container">
                    <article class="default-page__article">
                        @include('partials.page-header')
                        @includeFirst(['partials.content-page', 'partials.content'])
                    </article>
                </div>
            </div>
        @endif
    @endwhile
@endsection
