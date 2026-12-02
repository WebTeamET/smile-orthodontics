{{-- Web fonts. URLs live in config/theme.php → fonts. Preconnect first so the font CSS isn't delayed. --}}
@php($fonts = config('theme.fonts'))

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
@if ($fonts['typekit'])
    <link rel="preconnect" href="https://use.typekit.net" crossorigin>
    <link rel="preconnect" href="https://p.typekit.net" crossorigin>
@endif

<link rel="stylesheet" href="{{ $fonts['google'] }}">
@if ($fonts['typekit'])
    <link rel="stylesheet" href="{{ $fonts['typekit'] }}">
@endif
