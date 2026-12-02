{{--
  Site search results (Figma "Miscellaneous Pages / Mockups - Search Results" 2:33633): the blog
  listing layout with only the search field and no date / category row on the cards.
  See partials/blog-archive and App\View\Composers\BlogArchive.
--}}
@extends('layouts.app')

@section('content')
  @include('partials.blog-archive')
@endsection
