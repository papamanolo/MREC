@extends('plantillas.principal')
@section('title', 'Panel de control — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>ESPACIO DE TRABAJO</x-etiqueta-superior><h1>Panel de control</h1><p>Hola, {{ auth()->user()->name }}. Aquí tienes el estado del contenido.</p></div><x-boton-ui :href="route('admin.guides.create')">Nueva guía <span>＋</span></x-boton-ui></div>
            <div class="stats-grid">
                <x-tarjeta-estadistica label="Guías totales" :value="$guideCount" icon="▤" />
                <x-tarjeta-estadistica label="Publicadas" :value="$publishedCount" icon="◉" />
                <x-tarjeta-estadistica label="Categorías" :value="$categoryCount" icon="◫" />
                <x-tarjeta-estadistica label="Herramientas" :value="$toolCount" icon="⚒" />
            </div>
            <section class="admin-panel">
                <div class="panel-heading"><div><h2>Últimas guías</h2><p>Contenido reciente del taller.</p></div><a class="text-link" href="{{ route('admin.guides.index') }}">Administrar guías ↗</a></div>
                <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>GUÍA</th><th>CATEGORÍA</th><th>ESTADO</th><th></th></tr></thead><tbody>
                    @forelse ($recentGuides as $guide)
                        <tr><td><strong>{{ $guide->title }}</strong><small>Actualizada <time datetime="{{ $guide->updated_at->toDateString() }}">{{ $guide->updated_at->diffForHumans() }}</time></small></td><td>{{ $guide->category->name }}</td><td><x-insignia-estado :published="$guide->is_published" /></td><td><a class="table-action" href="{{ route('admin.guides.edit', $guide) }}">Editar →</a></td></tr>
                    @empty
                        <tr><td colspan="4">Aún no hay guías. Crea la primera para empezar.</td></tr>
                    @endforelse
                </tbody></table></div>
            </section>
        </div>
    </section>
@endsection
