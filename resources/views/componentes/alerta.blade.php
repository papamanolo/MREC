@props(['type' => 'info'])

<aside {{ $attributes->class(['alert-box', 'alert-'.$type]) }} role="{{ $type === 'error' ? 'alert' : 'note' }}">
    <span class="alert-symbol" aria-hidden="true">{{ $type === 'error' ? '!' : ($type === 'warning' ? '⚠' : '✓') }}</span>
    <div>{{ $slot }}</div>
</aside>
