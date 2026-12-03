@props(['published' => false])

<span class="status-pill {{ $published ? 'status-live' : 'status-draft' }}">
    <span></span>{{ $published ? 'Publicado' : 'Borrador' }}
</span>
