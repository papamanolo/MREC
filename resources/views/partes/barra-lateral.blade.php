<aside class="admin-sidebar" aria-label="Administración">
    <span class="sidebar-label">GESTIÓN</span>
    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">▦ <span>Resumen</span></a>
    <a class="{{ request()->routeIs('admin.crud') ? 'active' : '' }}" href="{{ route('admin.crud') }}">⌘ <span>Gestión de contenido</span></a>
    <a class="{{ request()->routeIs('admin.guides.*', 'admin.listas') ? 'active' : '' }}" href="{{ route('admin.guides.index') }}">▤ <span>Guías</span></a>
    <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">◫ <span>Categorías</span></a>
    <a class="{{ request()->routeIs('admin.tools.*') ? 'active' : '' }}" href="{{ route('admin.tools.index') }}">⚒ <span>Herramientas</span></a>
    <span class="sidebar-label sidebar-label-bottom">SITIO</span>
    <a href="{{ route('home') }}">↗ <span>Ver sitio</span></a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="sidebar-logout">⇥ <span>Cerrar sesión</span></button>
    </form>
</aside>
