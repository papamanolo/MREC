@props(['title', 'message'])

<div class="empty-state">
    <span class="empty-state-icon" aria-hidden="true">⌕</span>
    <h3>{{ $title }}</h3>
    <p>{{ $message }}</p>
    {{ $slot }}
</div>
