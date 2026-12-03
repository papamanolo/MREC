@props(['category'])

<a class="category-card" href="{{ route('categories.show', $category->slug) }}">
    <span class="category-icon" aria-hidden="true">{{ str_starts_with($category->slug, 'componentes') ? '⌁' : (str_starts_with($category->slug, 'mantenimiento') ? '◷' : '⌘') }}</span>
    <span class="category-card-copy">
        <strong>{{ $category->name }}</strong>
        <span>{{ $category->guides_count ?? $category->guides()->published()->count() }} guías <span aria-hidden="true">↗</span></span>
    </span>
</a>
