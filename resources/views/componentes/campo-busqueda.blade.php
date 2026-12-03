@props(['value' => '', 'placeholder' => 'Buscar guías...'])

<form class="search-field" action="{{ route('guides.index') }}" method="GET" role="search">
    <label class="sr-only" for="guide-search">Buscar en las guías</label>
    <span aria-hidden="true">⌕</span>
    <input id="guide-search" type="search" name="q" value="{{ $value }}" placeholder="{{ $placeholder }}">
    <button type="submit">Buscar <span aria-hidden="true">→</span></button>
</form>
