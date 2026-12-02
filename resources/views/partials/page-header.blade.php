<div class="page-header">
  <h1 class="page-header__title">{!! $title !!}</h1>
  @if ($subtitle)
    {{-- A page's manual excerpt, as the small line under the title (Default Template 2:33950). --}}
    <p class="page-header__subtitle">{{ $subtitle }}</p>
  @endif
</div>
