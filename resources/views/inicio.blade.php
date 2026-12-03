@extends('plantillas.principal')

@section('title', 'MREC — Aprende a reparar tu computadora')
@section('meta_description', 'Guías prácticas para instalar Linux y Windows, cuidar tu equipo y reparar componentes de computadora.')

@section('content')
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-copy">
                <x-etiqueta-superior>MANUAL ABIERTO · EDICIÓN 01</x-etiqueta-superior>
                <h1>Tu computadora.<br><span>Entendida.</span><br>Reparada.</h1>
                <p>Aprende a cuidar y reparar tu equipo con guías honestas, claras y hechas para llevar a la práctica.</p>
                <div class="hero-actions">
                    <x-boton-ui :href="route('guides.index')">Explorar guías <span aria-hidden="true">→</span></x-boton-ui>
                    <a class="quiet-link" href="{{ route('pages.safety') }}"><span class="play-icon">▶</span> Empieza con seguridad</a>
                </div>
                <div class="hero-proof">
                    <div class="avatar-stack" aria-hidden="true"><span>01</span><span>02</span><span>03</span></div>
                    <span><strong>{{ $guideCount }} guías</strong> para empezar a resolver</span>
                </div>
            </div>
            <figure class="hero-art" aria-label="Ilustración de una placa de circuito">
                <div class="art-glow"></div>
                <div class="circuit-label label-top"><span class="online-dot"></span> SISTEMA LISTO <strong>01</strong></div>
                <div class="circuit-board">
                    <div class="board-ring ring-one"></div><div class="board-ring ring-two"></div>
                    <div class="chip-main"><span>MREC</span><small>GUÍA TÉCNICA<br>ED. 01</small></div>
                    <span class="board-pin pin-a"></span><span class="board-pin pin-b"></span>
                    <span class="board-trace trace-a"></span><span class="board-trace trace-b"></span>
                    <span class="board-trace trace-c"></span><span class="board-trace trace-d"></span>
                    <span class="board-node node-a"></span><span class="board-node node-b"></span>
                    <span class="board-node node-c"></span><span class="board-node node-d"></span>
                    <span class="board-code code-a">CPU_01</span><span class="board-code code-b">RAM_A2</span>
                    <figcaption class="sr-only">Ilustración técnica de una placa de circuito con el nombre de MREC.</figcaption>
                </figure>
                <div class="circuit-label label-bottom"><span>DIAGNÓSTICO</span><strong>EN PROGRESO</strong><i></i><i></i><i></i><i></i></div>
            </div>
        </div>
        <div class="container hero-scroll"><span>01 / 04</span><span class="scroll-line"></span><span>DESLIZA PARA EXPLORAR</span></div>
    </section>

    <section class="container section-block">
        <div class="section-topline"><x-etiqueta-superior>RUTAS DE APRENDIZAJE</x-etiqueta-superior><span>01 — 03</span></div>
        <x-encabezado-seccion title="¿Por dónde empezamos?" description="Encuentra el tema que necesitas y ve directo al grano." />
        <div class="category-grid">
            @forelse ($categories as $category)
                <x-tarjeta-categoria :category="$category" />
            @empty
                <x-estado-vacio title="Estamos preparando las guías" message="En breve encontrarás rutas de aprendizaje aquí." />
            @endforelse
        </div>
    </section>

    <section class="band-section">
        <div class="container">
            <div class="section-topline"><x-etiqueta-superior>ELIGE TU MISIÓN</x-etiqueta-superior><span>HERRAMIENTAS PARA CADA NIVEL</span></div>
            <div class="feature-grid">
                <x-tarjeta-destacada title="Instala tu sistema" description="Linux y Windows, desde el USB hasta el primer inicio." :href="route('pages.linux')" icon="⌘" />
                <x-tarjeta-destacada title="Cuida tu equipo" description="Rutinas preventivas que evitan fallos y alargan su vida." :href="route('pages.maintenance')" icon="◷" />
                <x-tarjeta-destacada title="Repara componentes" description="Memoria RAM, procesador y otras piezas con seguridad." :href="route('pages.hardware')" icon="⌁" />
            </div>
        </div>
    </section>

    <section class="container section-block">
        <div class="section-topline"><x-etiqueta-superior>GUÍAS RECIENTES</x-etiqueta-superior><span>ACTUALIZADAS PARA TI</span></div>
        <x-encabezado-seccion title="Aprende haciendo" description="Instrucciones directas, con seguridad en cada paso." :link="route('guides.index')" link-text="Ver todas las guías" />
        <div class="guide-grid">
            @forelse ($featuredGuides as $guide)
                <x-tarjeta-guia :guide="$guide" />
            @empty
                <x-estado-vacio title="Aún no hay guías publicadas" message="Carga el contenido inicial para ver tutoriales aquí." />
            @endforelse
        </div>
    </section>

    <section class="container safety-strip">
        <div class="safety-symbol">!</div>
        <div><strong>Antes de abrir el gabinete, primero la seguridad.</strong><p>Desconecta la corriente, protege tus datos y evita trabajar con componentes energizados.</p></div>
        <x-boton-ui variant="outline" :href="route('pages.safety')">Leer medidas de seguridad <span aria-hidden="true">↗</span></x-boton-ui>
    </section>
@endsection
