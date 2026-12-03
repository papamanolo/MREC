@extends('plantillas.principal')
@section('title', 'Administrar categorías — MREC')
@section('content')
    <section class="container admin-layout">
        @include('partes.barra-lateral')
        <div class="admin-content">
            <div class="admin-heading"><div><x-etiqueta-superior>ORGANIZACIÓN</x-etiqueta-superior><h1>Categorías</h1><p>Las categorías agrupan guías relacionadas.</p></div><x-boton-ui :href="route('admin.categories.create')">Nueva categoría <span>＋</span></x-boton-ui></div>
            <section class="admin-panel"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>CATEGORÍA</th><th>DIRECCIÓN WEB</th><th>GUÍAS</th><th>ACCIONES</th></tr></thead><tbody>
                @forelse ($categories as $category)
                    <tr><td><strong>{{ $category->name }}</strong><small>{{ $category->description }}</small></td><td><code>{{ $category->slug }}</code></td><td>{{ $category->guides_count }}</td><td><div class="row-actions"><a class="table-action" href="{{ route('admin.categories.edit', $category) }}">Editar</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría?')">@csrf @method('DELETE')<button class="danger-link" type="submit">Eliminar</button></form></div></td></tr>
                @empty
                    <tr><td colspan="4">No hay categorías registradas.</td></tr>
                @endforelse
            </tbody></table></div><div class="pagination-wrap">{{ $categories->links() }}</div></section>
        </div>
    </section>
@endsection
