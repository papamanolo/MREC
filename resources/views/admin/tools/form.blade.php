@extends('plantillas.principal')
@section('title', $title.' — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>INVENTARIO COMPARTIDO</x-etiqueta-superior><h1>{{ $title }}</h1><p>Registra herramientas seguras y reutilizables.</p></div><a class="quiet-link" href="{{ route('admin.tools.index') }}">← Volver al listado</a></div>
            <form class="admin-form narrow-form" method="POST" action="{{ $tool->exists ? route('admin.tools.update', $tool) : route('admin.tools.store') }}">
                @csrf
                @if ($tool->exists) @method('PUT') @endif
                <div class="field"><label for="name">Nombre</label><input id="name" name="name" value="{{ old('name', $tool->name) }}" maxlength="120" required></div>
                <div class="field"><label for="slug">Dirección web</label><input id="slug" name="slug" value="{{ old('slug', $tool->slug) }}" maxlength="140" required></div>
                <div class="field"><label for="description">Descripción</label><textarea id="description" name="description" rows="4">{{ old('description', $tool->description) }}</textarea></div>
                <div class="form-actions"><x-boton-ui type="submit">{{ $tool->exists ? 'Guardar cambios' : 'Agregar herramienta' }}</x-boton-ui><a class="quiet-link" href="{{ route('admin.tools.index') }}">Cancelar</a></div>
            </form>
        </div>
    </section>
@endsection
