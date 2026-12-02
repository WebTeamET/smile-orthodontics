{{--
  Move up / move down / remove buttons for a repeater row in admin/branding.blade.php.
  $list = Alpine expression for the array, $item = item name for screen readers. `index` comes from the surrounding x-for.
--}}
<div class="row-actions">
    <button type="button" class="icon-btn" @click="move({{ $list }}, index, -1)" :disabled="index === 0"
            aria-label="{{ sprintf(__('Move %s up', 'sage'), $item) }}" title="{{ __('Move up', 'sage') }}">
        <span class="dashicons dashicons-arrow-up-alt2"></span>
    </button>
    <button type="button" class="icon-btn" @click="move({{ $list }}, index, 1)" :disabled="index === {{ $list }}.length - 1"
            aria-label="{{ sprintf(__('Move %s down', 'sage'), $item) }}" title="{{ __('Move down', 'sage') }}">
        <span class="dashicons dashicons-arrow-down-alt2"></span>
    </button>
    <button type="button" class="icon-btn icon-btn--remove" @click="{{ $list }}.splice(index, 1)"
            aria-label="{{ sprintf(__('Remove %s', 'sage'), $item) }}" title="{{ __('Remove', 'sage') }}">
        <span class="dashicons dashicons-trash"></span>
    </button>
</div>
