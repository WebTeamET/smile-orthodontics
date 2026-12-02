{{--
  Blog listings: the Posts page and every post archive (category, tag, author, date) share one layout
  (Figma "Footer Page - Ortho 101 - Blog" 2:28434). See partials/blog-archive and App\Support\Blog.
--}}
@extends('layouts.app')

@section('content')
  @include('partials.blog-archive')
@endsection
