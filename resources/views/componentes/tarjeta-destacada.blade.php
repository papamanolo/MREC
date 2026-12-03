@props(['title', 'description', 'href', 'icon' => '✳'])

<a class="feature-card" href="{{ $href }}">
    <span class="feature-icon" aria-hidden="true">{{ $icon }}</span>
    <span class="feature-card-text"><strong>{{ $title }}</strong><span>{{ $description }}</span></span>
    <span class="feature-arrow" aria-hidden="true">↗</span>
</a>
