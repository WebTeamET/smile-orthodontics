{{-- Site search (Figma: white pill field + Search button; mobile hides the button, Enter submits). --}}
<form role="search" method="get" class="search-form" action="{{ home_url('/') }}">
    <label class="sr-only" for="{{ $id }}">{{ __('Search the site', 'radicle') }}</label>
    <input
        id="{{ $id }}"
        class="search-form__input"
        type="search"
        name="s"
        value="{{ get_search_query() }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        data-search-input
    >
    <button type="submit" class="btn btn-primary search-form__submit">{{ __('Search', 'radicle') }}</button>
</form>
