@extends('plantillas.principal')
@section('title', 'Instalar Linux — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Sistemas operativos' => null, 'Linux' => null]" />
        <x-encabezado-pagina eyebrow="SISTEMAS OPERATIVOS · 01" title="Linux, a tu manera." description="Prepara un USB de arranque, prueba el escritorio y aprende a instalar una distribución con cuidado." />
        <div class="editorial-grid">
            <article class="editorial-card editorial-primary"><span class="editorial-number">01</span><h2>Antes de instalar</h2><p>Haz una copia verificada de tus archivos. Revisa los requisitos de la distribución, el espacio disponible y la opción de arranque seguro en el manual del equipo.</p><a class="text-link" href="{{ route('pages.safety') }}">Lista de seguridad <span>↗</span></a></article>
            <article class="editorial-card"><span class="editorial-number">02</span><h2>Prepara el USB</h2><p>Descarga la imagen desde el sitio oficial, verifica su integridad cuando el proveedor publique una suma y usa una memoria USB vacía.</p></article>
            <article class="editorial-card"><span class="editorial-number">03</span><h2>Prueba antes de cambiar</h2><p>Inicia el modo de prueba para revisar Wi-Fi, sonido y pantalla antes de modificar el disco.</p></article>
        </div>
        <div class="content-callout"><span class="callout-index">GUÍA RECOMENDADA</span><h2>Instalar Linux Mint desde una memoria USB</h2><p>Una ruta guiada para crear el medio, probar el escritorio y completar la instalación.</p><x-boton-ui :href="route('guides.show', 'instalar-linux-mint-usb')">Abrir guía <span>→</span></x-boton-ui></div>
        <details class="content-details"><summary>¿Qué distribución de Linux puedo elegir?</summary><p>Linux Mint es una opción de escritorio popular. También puedes comparar distribuciones según los requisitos de tu equipo y descargar siempre desde el sitio oficial de cada proyecto.</p></details>
    </section>
@endsection
