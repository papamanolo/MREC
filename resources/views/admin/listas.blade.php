@extends('plantillas.principal')
@section('title', 'Listas de contenido — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>ÍNDICE DE REGISTROS</x-etiqueta-superior><h1>Listas</h1><p>Accesos rápidos a los recursos del sitio.</p></div><x-boton-ui :href="route('admin.crud')">Administrar el sitio <span>→</span></x-boton-ui></div>
            <div class="list-hub">
                <a href="{{ route('admin.guides.index') }}"><span>▤</span><div><strong>Guías</strong><small>Ver, editar y publicar instrucciones</small></div><b>{{ $guideCount }}</b><i>↗</i></a>
                <a href="{{ route('admin.categories.index') }}"><span>◫</span><div><strong>Categorías</strong><small>Organizar las rutas de aprendizaje</small></div><b>{{ $categoryCount }}</b><i>↗</i></a>
                <a href="{{ route('admin.tools.index') }}"><span>⚒</span><div><strong>Herramientas</strong><small>Consultar el inventario compartido</small></div><b>{{ $toolCount }}</b><i>↗</i></a>
            </div>
        </div>
    </section>
@endsection
