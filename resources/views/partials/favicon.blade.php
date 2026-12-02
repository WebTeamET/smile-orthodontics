{{--
  Theme favicons (generated from the smile logo, files in the theme's favicon/ folder).
  If a Site Icon is set in Appearance → Customize → Site Identity, WordPress prints its own
  icon tags through wp_head(), so these are skipped to avoid duplicates.
  favicon.ico is in the theme folder here (smileorthodontics.com keeps it in the web root), so it deploys with the theme.
--}}
@unless (has_site_icon())
    @php($favicon = get_theme_file_uri('favicon'))
    <link rel="icon" href="{{ $favicon }}/favicon.ico" sizes="48x48">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ $favicon }}/icon-192.png">
    <link rel="apple-touch-icon" href="{{ $favicon }}/apple-touch-icon.png">
    <link rel="manifest" href="{{ $favicon }}/site.webmanifest">
@endunless
<meta name="theme-color" content="#004f87">
