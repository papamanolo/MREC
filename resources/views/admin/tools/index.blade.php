@extends('plantillas.principal')
@section('title', 'Administrar herramientas — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>INVENTARIO COMPARTIDO</x-etiqueta-superior><h1>Herramientas</h1><p>Un catálogo común para asociar herramientas con distintas guías.</p></div><x-boton-ui :href="route('admin.tools.create')">Agregar herramienta <span>＋</span></x-boton-ui></div>
            <section class="admin-panel"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>HERRAMIENTA</th><th>DIRECCIÓN WEB</th><th>GUÍAS ASOCIADAS</th><th>ACCIONES</th></tr></thead><tbody>
                @forelse ($tools as $tool)
                    <tr><td><strong>{{ $tool->name }}</strong><small>{{ $tool->description }}</small></td><td><code>{{ $tool->slug }}</code></td><td>{{ $tool->guides_count }}</td><td><div class="row-actions"><a class="table-action" href="{{ route('admin.tools.edit', $tool) }}">Editar</a><form method="POST" action="{{ route('admin.tools.destroy', $tool) }}" onsubmit="return confirm('¿Eliminar esta herramienta?')">@csrf @method('DELETE')<button class="danger-link" type="submit">Eliminar</button></form></div></td></tr>
                @empty
                    <tr><td colspan="4">No hay herramientas registradas.</td></tr>
                @endforelse
            </tbody></table></div><div class="pagination-wrap">{{ $tools->links() }}</div></section>
        </div>
    </section>
@endsection
