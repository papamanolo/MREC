@extends('plantillas.principal')

@section('title', 'Categorías — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Categorías' => null]" />
        <x-encabezado-pagina eyebrow="ORGANIZA TU APRENDIZAJE" title="Cada reparación tiene su ruta" description="Explora las áreas principales del taller digital y encuentra guías relacionadas." />
        <div class="category-grid category-grid-large">
            @forelse ($categories as $category)
                <x-tarjeta-categoria :category="$category" />
            @empty
                <x-estado-vacio title="Todavía no hay categorías" message="Las categorías aparecerán cuando se cargue el contenido." />
            @endforelse
        </div>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('guides.index')">Explorar todas las guías</x-boton-ui></div>
    </section>
@endsection
