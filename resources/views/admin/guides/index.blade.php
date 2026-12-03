@extends('plantillas.principal')
@section('title', 'Administrar guías — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>CONTENIDO EDITORIAL</x-etiqueta-superior><h1>Guías</h1><p>Revisa borradores y administra las guías publicadas.</p></div><x-boton-ui :href="route('admin.guides.create')">Nueva guía <span>＋</span></x-boton-ui></div>
            <section class="admin-panel">
                <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>GUÍA</th><th>CATEGORÍA</th><th>NIVEL</th><th>ESTADO</th><th>ACCIONES</th></tr></thead><tbody>
                    @forelse ($guides as $guide)
                        <tr><td><strong>{{ $guide->title }}</strong><small>{{ $guide->duration_minutes }} min · {{ $guide->slug }}</small></td><td>{{ $guide->category->name }}</td><td>{{ ucfirst($guide->level) }}</td><td><x-insignia-estado :published="$guide->is_published" /></td><td><div class="row-actions"><a class="table-action" href="{{ route('admin.guides.edit', $guide) }}">Editar</a><form method="POST" action="{{ route('admin.guides.destroy', $guide) }}" onsubmit="return confirm('¿Eliminar esta guía?')">@csrf @method('DELETE')<button class="danger-link" type="submit">Eliminar</button></form></div></td></tr>
                    @empty
                        <tr><td colspan="5">No hay guías registradas.</td></tr>
                    @endforelse
                </tbody></table></div>
                <div class="pagination-wrap">{{ $guides->links() }}</div>
            </section>
        </div>
    </section>
@endsection
