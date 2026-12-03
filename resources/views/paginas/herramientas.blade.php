@extends('plantillas.principal')
@section('title', 'Herramientas de reparación — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Herramientas' => null]" />
        <x-encabezado-pagina eyebrow="PREPARA TU MESA" title="Las herramientas adecuadas ayudan." description="No necesitas un taller completo para empezar. Elige herramientas seguras y apropiadas para tu equipo." />
        <div class="tool-catalog">
            @forelse ($tools as $tool)
                <article class="tool-catalog-card"><span class="tool-catalog-icon">⚒</span><div><h2>{{ $tool->name }}</h2><p>{{ $tool->description }}</p><small>{{ $tool->guides_count }} guías relacionadas</small></div></article>
            @empty
                <x-estado-vacio title="Estamos preparando el inventario" message="Las herramientas recomendadas aparecerán aquí." />
            @endforelse
        </div>
    </section>
@endsection
