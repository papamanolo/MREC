@extends('plantillas.principal')
@section('title', $title.' — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>CONTENIDO EDITORIAL</x-etiqueta-superior><h1>{{ $title }}</h1><p>Redacta instrucciones concretas y revisa la compatibilidad antes de publicar.</p></div><a class="quiet-link" href="{{ route('admin.guides.index') }}">← Volver al listado</a></div>
            @php($stepBodies = old('steps', $guide->exists ? $guide->steps->pluck('body')->all() : ['']))
            @php($selectedTools = old('tool_ids', $guide->exists ? $guide->tools->modelKeys() : []))
            <form class="admin-form" method="POST" action="{{ $guide->exists ? route('admin.guides.update', $guide) : route('admin.guides.store') }}">
                @csrf
                @if ($guide->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field field-wide"><label for="title">Título</label><input id="title" name="title" value="{{ old('title', $guide->title) }}" required maxlength="180"></div>
                    <div class="field field-wide"><label for="slug">Dirección web</label><input id="slug" name="slug" value="{{ old('slug', $guide->slug) }}" required maxlength="200"><small>Usa minúsculas, números y guiones. Ejemplo: cambiar-memoria-ram</small></div>
                    <div class="field"><label for="category_id">Categoría</label><select id="category_id" name="category_id" required><option value="">Elige una categoría</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $guide->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
                    <div class="field"><label for="level">Nivel</label><select id="level" name="level" required>@foreach (['principiante' => 'Principiante', 'intermedio' => 'Intermedio', 'avanzado' => 'Avanzado'] as $value => $label)<option value="{{ $value }}" @selected(old('level', $guide->level ?: 'principiante') === $value)>{{ $label }}</option>@endforeach</select></div>
                    <div class="field"><label for="duration_minutes">Tiempo aproximado (minutos)</label><input id="duration_minutes" name="duration_minutes" type="number" min="1" max="1440" value="{{ old('duration_minutes', $guide->duration_minutes ?: 15) }}" required></div>
                    <div class="field field-wide"><label for="excerpt">Resumen</label><textarea id="excerpt" name="excerpt" rows="2" maxlength="280" required>{{ old('excerpt', $guide->excerpt) }}</textarea></div>
                    <div class="field field-wide"><label for="introduction">Introducción</label><textarea id="introduction" name="introduction" rows="4" required>{{ old('introduction', $guide->introduction) }}</textarea></div>
                    <div class="field field-wide"><label>Pasos de la guía</label><p class="field-hint">Escribe una instrucción por campo. Puedes agregar varias indicaciones breves.</p>
                        @foreach ($stepBodies as $stepBody)
                            <label class="sr-only" for="step-{{ $loop->index }}">Paso {{ $loop->iteration }}</label>
                            <textarea id="step-{{ $loop->index }}" name="steps[]" rows="2" required placeholder="Paso {{ $loop->iteration }}">{{ $stepBody }}</textarea>
                        @endforeach
                    </div>
                    @if ($tools->isNotEmpty())
                        <fieldset class="field field-wide tools-field"><legend>Herramientas relacionadas</legend><div class="tool-select-grid">
                            @foreach ($tools as $tool)
                                <label><input type="checkbox" name="tool_ids[]" value="{{ $tool->id }}" @checked(in_array($tool->id, $selectedTools))><span>{{ $tool->name }}</span></label>
                            @endforeach
                        </div></fieldset>
                    @endif
                    <label class="publish-toggle"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $guide->is_published))><span><strong>Publicar guía</strong><small>Si está desactivado, solo aparece en el panel de administración.</small></span></label>
                </div>
                <div class="form-actions"><x-boton-ui type="submit">{{ $guide->exists ? 'Guardar cambios' : 'Crear guía' }} <span>→</span></x-boton-ui><a class="quiet-link" href="{{ route('admin.guides.index') }}">Cancelar</a></div>
            </form>
        </div>
    </section>
@endsection
