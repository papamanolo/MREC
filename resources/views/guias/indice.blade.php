@extends('plantillas.principal')

@section('title', 'Guías prácticas — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Guías' => null]" />
        <x-encabezado-pagina eyebrow="BIBLIOTECA TÉCNICA" title="Guías para resolverlo" description="Busca una reparación o recorre los pasos a tu ritmo. Cada guía señala el nivel y el tiempo aproximado." />
        <x-campo-busqueda :value="$search" placeholder="Ej. cambiar RAM, instalar Linux..." />
        <div class="listing-meta"><span>{{ $guides->total() }} resultados</span><span>ORDENADOS POR FECHA</span></div>
        <div class="guide-grid">
            @forelse ($guides as $guide)
                <x-tarjeta-guia :guide="$guide" />
            @empty
                <x-estado-vacio title="No encontramos esa guía" message="Prueba con otras palabras o explora todas las categorías.">
                    <x-boton-ui :href="route('categories.index')">Ver categorías</x-boton-ui>
                </x-estado-vacio>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $guides->links() }}</div>
    </section>
@endsection
