@props(['title', 'description' => null, 'eyebrow' => null])

<header class="page-heading">
    @if ($eyebrow)
        <x-etiqueta-superior>{{ $eyebrow }}</x-etiqueta-superior>
    @endif
    <h1>{{ $title }}</h1>
    @if ($description)
        <p>{{ $description }}</p>
    @endif
</header>
