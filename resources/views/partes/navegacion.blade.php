<nav class="main-nav" aria-label="Navegación principal">
    <div class="container nav-inner">
        <div class="nav-links">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
            <a class="{{ request()->routeIs('guides.*') ? 'active' : '' }}" href="{{ route('guides.index') }}">Guías</a>
            <a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categorías</a>
            <a class="{{ request()->routeIs('pages.linux') || request()->routeIs('pages.windows') ? 'active' : '' }}" href="{{ route('pages.linux') }}">Sistemas operativos</a>
            <a class="{{ request()->routeIs('pages.maintenance') ? 'active' : '' }}" href="{{ route('pages.maintenance') }}">Mantenimiento</a>
            <a class="{{ request()->routeIs('pages.hardware') ? 'active' : '' }}" href="{{ route('pages.hardware') }}">Componentes</a>
        </div>
        <a class="nav-help" href="{{ route('pages.safety') }}"><span>!</span> Seguridad primero</a>
        <div class="nav-account">
            @guest
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a class="nav-register" href="{{ route('register') }}">Crear cuenta <span aria-hidden="true">↗</span></a>
            @else
                <span class="nav-greeting">Hola, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @endguest
        </div>
    </div>
</nav>
