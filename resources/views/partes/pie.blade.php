<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand" href="{{ route('home') }}"><x-marca /><span class="brand-copy"><strong>MREC</strong><small>taller digital</small></span></a>
            <p>Conocimiento práctico para que tu equipo siga funcionando.</p>
        </div>
        <div class="footer-links">
            <strong>Explorar</strong>
            <a href="{{ route('guides.index') }}">Ver todas las guías</a>
            <a href="{{ route('categories.index') }}">Categorías</a>
            <a href="{{ route('pages.tools') }}">Herramientas</a>
        </div>
        <div class="footer-links">
            <strong>Aprender</strong>
            <a href="{{ route('pages.linux') }}">Linux</a>
            <a href="{{ route('pages.windows') }}">Windows</a>
            <a href="{{ route('pages.safety') }}">Seguridad</a>
        </div>
        <div class="footer-note">
            <span class="online-dot"></span>
            <span>Aprende a reparar, paso a paso.</span>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ date('Y') }} MREC · Taller digital</span>
        <a href="{{ route('pages.about') }}">Acerca del proyecto</a>
    </div>
</footer>
