@extends('plantillas.principal')

@section('title', $category->name.' — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Categorías' => route('categories.index'), $category->name => null]" />
        <x-encabezado-pagina eyebrow="RUTA DE APRENDIZAJE" :title="$category->name" :description="$category->description" />
        <div class="listing-meta"><span>{{ $guides->total() }} guías disponibles</span><span>ELIGE TU SIGUIENTE PASO</span></div>
        <div class="guide-grid">
            @forelse ($guides as $guide)
                <x-tarjeta-guia :guide="$guide" />
            @empty
                <x-estado-vacio title="Estamos preparando esta ruta" message="Pronto añadiremos guías a esta categoría." />
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $guides->links() }}</div>
    </section>
@endsection
