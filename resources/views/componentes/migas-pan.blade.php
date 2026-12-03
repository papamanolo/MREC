@props(['items' => []])

<nav class="breadcrumbs" aria-label="Ruta de navegación">
    <a href="{{ route('home') }}">Inicio</a>
    @foreach ($items as $label => $href)
        <span aria-hidden="true">/</span>
        @if ($loop->last || ! $href)
            <span aria-current="page">{{ $label }}</span>
        @else
            <a href="{{ $href }}">{{ $label }}</a>
        @endif
    @endforeach
</nav>
