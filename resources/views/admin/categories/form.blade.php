@extends('plantillas.principal')
@section('title', $title.' — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>ORGANIZACIÓN</x-etiqueta-superior><h1>{{ $title }}</h1><p>Usa un nombre claro y una dirección fácil de compartir.</p></div><a class="quiet-link" href="{{ route('admin.categories.index') }}">← Volver al listado</a></div>
            <form class="admin-form narrow-form" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                @if ($category->exists) @method('PUT') @endif
                <div class="field"><label for="name">Nombre</label><input id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="100" required></div>
                <div class="field"><label for="slug">Dirección web</label><input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="120" required><small>Ejemplo: mantenimiento-preventivo</small></div>
                <div class="field"><label for="description">Descripción</label><textarea id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea></div>
                <div class="form-actions"><x-boton-ui type="submit">{{ $category->exists ? 'Guardar cambios' : 'Crear categoría' }}</x-boton-ui><a class="quiet-link" href="{{ route('admin.categories.index') }}">Cancelar</a></div>
            </form>
        </div>
    </section>
@endsection
