<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Fade-up animations: hide targets before first paint (no flash). If animation.js
         hasn't taken over after 3s (blocked/failed), show everything. Reduced motion: never hide. --}}
    <script>
      if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('js-anim');
        setTimeout(function () { if (!window.__smileAnimReady) document.documentElement.classList.remove('js-anim'); }, 3000);
      }
    </script>
    @php(do_action('get_header'))
    @php(wp_head())
    @include('partials.favicon')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body @php(body_class())>
    @php(wp_body_open())

    <div id="app">
      <a class="skip-link" href="#main">
        {{ __('Skip to content', 'sage') }}
      </a>

      @include('sections.header')

      <main id="main" class="site-main" tabindex="-1">
        @yield('content')
      </main>

      @hasSection('sidebar')
        <aside class="sidebar">
          @yield('sidebar')
        </aside>
      @endif

      @include('sections.footer')
    </div>

    @include('partials.appointment-modal')
    @include('partials.image-zoom-dialog')

    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
