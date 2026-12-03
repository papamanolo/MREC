@props(['label', 'value', 'icon' => '▤'])

<article class="stat-card">
    <span class="stat-icon" aria-hidden="true">{{ $icon }}</span>
    <span class="stat-label">{{ $label }}</span>
    <strong>{{ $value }}</strong>
</article>
