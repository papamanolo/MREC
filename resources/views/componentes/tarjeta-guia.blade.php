@props(['guide'])

<article class="guide-card">
    <a class="guide-card-top" href="{{ route('guides.show', $guide->slug) }}">
        <span class="card-category">{{ $guide->category->name }}</span>
        <span class="card-arrow" aria-hidden="true">↗</span>
    </a>
    <h3><a href="{{ route('guides.show', $guide->slug) }}">{{ $guide->title }}</a></h3>
    <p>{{ $guide->excerpt }}</p>
    <div class="guide-card-meta">
        <span>{{ ucfirst($guide->level) }}</span>
        <span>{{ $guide->duration_minutes }} min</span>
    </div>
</article>
