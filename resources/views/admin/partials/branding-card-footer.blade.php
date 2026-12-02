{{--
  Card footer: Save button + inline notice.
  $section is the camelCase section name used by the Alpine state in admin/branding.blade.php:
  save{Section}Settings(), saving{Section}, {section}Message, {section}MessageType.
--}}
@php($pascal = ucfirst($section))
<div class="branding-card-footer">
    <button type="button" class="button button-primary" @click="save{{ $pascal }}Settings()" :disabled="saving{{ $pascal }}">
        <span x-show="!saving{{ $pascal }}">{{ $label }}</span>
        <span x-show="saving{{ $pascal }}" x-cloak>{{ __('Saving…', 'sage') }}</span>
    </button>
    <span role="status" aria-live="polite">
        <span x-show="{{ $section }}Message" x-text="{{ $section }}Message" x-cloak
              :class="{{ $section }}MessageType === 'success' ? 'is-success' : 'is-error'"
              class="save-notice"></span>
    </span>
</div>
