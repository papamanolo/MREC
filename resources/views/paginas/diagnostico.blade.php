@extends('plantillas.principal')
@section('title', 'Diagnóstico inicial — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Diagnóstico' => null]" />
        <x-encabezado-pagina eyebrow="ANTES DE CAMBIAR PIEZAS" title="Primero observa. Después diagnostica." description="Registra los síntomas y cambia una sola variable a la vez. Así sabrás qué resolvió el problema." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Describe el síntoma</h2><p>¿Cuándo ocurre? ¿Hay luces, sonidos o mensajes? Anota cualquier cambio reciente.</p></article>
            <article><span>02</span><h2>Revisa conexiones</h2><p>Comprueba alimentación, cables externos y ventilación sin desmontar componentes.</p></article>
            <article><span>03</span><h2>Consulta el manual</h2><p>Busca códigos de error y señales LED en la documentación del fabricante.</p></article>
            <article><span>04</span><h2>Prueba con cuidado</h2><p>Haz un solo cambio, registra el resultado y vuelve atrás si el síntoma empeora.</p></article>
        </div>
        <x-encabezado-seccion title="Elige el síntoma" description="Abre una revisión concreta y avanza sin cambiar varias cosas a la vez." />
        <div class="hardware-grid">
            <x-tarjeta-destacada title="No enciende" description="Comprueba corriente, cargador, luces y señales de inicio." :href="route('pages.diagnostico_no_enciende')" icon="⏻" />
            <x-tarjeta-destacada title="Pantalla azul" description="Anota el código y revisa cambios recientes del sistema." :href="route('pages.pantalla_azul')" icon="▣" />
            <x-tarjeta-destacada title="Se calienta demasiado" description="Revisa ventilación, ventiladores y cuándo sube la temperatura." :href="route('pages.sobrecalentamiento')" icon="◉" />
            <x-tarjeta-destacada title="Problemas de Wi-Fi" description="Aísla si falla la computadora, la red o el router." :href="route('pages.problemas_wifi')" icon="⌁" />
            <x-tarjeta-destacada title="Teclado o mouse" description="Prueba conexiones, baterías y otros puertos antes de reemplazarlos." :href="route('pages.fallas_teclado_mouse')" icon="⌨" />
            <x-tarjeta-destacada title="Primer arranque" description="Comprueba conexiones y temperaturas después de una reparación." :href="route('pages.primer_arranque')" icon="✓" />
        </div>
        <div class="page-cta"><x-boton-ui :href="route('guides.index')">Buscar una guía relacionada</x-boton-ui></div>
    </section>
@endsection
