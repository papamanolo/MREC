<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="MREC, inicio">
            <x-marca />
            <span class="brand-copy"><strong>MREC</strong><small>taller digital</small></span>
        </a>
        <form class="top-search" action="{{ route('guides.index') }}" method="GET" role="search">
            <label class="sr-only" for="top-search">Buscar una reparación</label>
            <span aria-hidden="true">⌕</span>
            <input id="top-search" type="search" name="q" value="{{ request('q') }}" placeholder="¿Qué necesitas reparar?">
            <kbd>⌘ K</kbd>
        </form>
        <a class="top-admin" href="{{ auth()->check() && auth()->user()->is_admin ? route('admin.dashboard') : (auth()->check() ? route('home') : route('login')) }}">
            <span class="online-dot"></span>
            {{ auth()->check() ? (auth()->user()->is_admin ? 'Panel de control' : 'Mi cuenta') : 'Iniciar sesión' }}
            <span aria-hidden="true">↗</span>
        </a>
    </div>
</header>
