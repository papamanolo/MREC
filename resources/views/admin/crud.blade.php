@extends('plantillas.principal')
@section('title', 'Gestión de contenido — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>GESTIÓN DE CONTENIDO</x-etiqueta-superior><h1>Administrar el sitio</h1><p>Crea, consulta, actualiza y elimina los recursos del sitio.</p></div></div>
            <div class="crud-grid">
                <article class="crud-card"><span class="crud-icon">▤</span><small>CONTENIDO EDITORIAL</small><h2>Guías</h2><p>Organiza instrucciones, pasos, herramientas y estado de publicación.</p><div class="crud-actions"><x-boton-ui :href="route('admin.guides.index')">Ver listado</x-boton-ui><a class="text-link" href="{{ route('admin.guides.create') }}">Crear guía +</a></div></article>
                <article class="crud-card"><span class="crud-icon">◫</span><small>ORGANIZACIÓN</small><h2>Categorías</h2><p>Administra las rutas que agrupan las guías relacionadas.</p><div class="crud-actions"><x-boton-ui variant="outline" :href="route('admin.categories.index')">Ver categorías</x-boton-ui><a class="text-link" href="{{ route('admin.categories.create') }}">Crear +</a></div></article>
                <article class="crud-card"><span class="crud-icon">⚒</span><small>INVENTARIO</small><h2>Herramientas</h2><p>Mantén una lista común para reutilizarla en distintas guías.</p><div class="crud-actions"><x-boton-ui variant="outline" :href="route('admin.tools.index')">Ver herramientas</x-boton-ui><a class="text-link" href="{{ route('admin.tools.create') }}">Agregar +</a></div></article>
            </div>
            <x-alerta type="info">La administración requiere una sesión iniciada. No publiques instrucciones sin revisar antes las advertencias de seguridad.</x-alerta>
        </div>
    </section>
@endsection
