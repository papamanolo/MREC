@extends('plantillas.principal')
@section('title', 'Instalar Windows — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Sistemas operativos' => null, 'Windows' => null]" />
        <x-encabezado-pagina eyebrow="SISTEMAS OPERATIVOS · 02" title="Windows, instalación limpia." description="Revisa compatibilidad, prepara el medio oficial y vuelve a poner en marcha tu computadora." />
        <x-alerta type="warning">Verifica el respaldo y la edición/licencia antes de borrar o modificar particiones.</x-alerta>
        <div class="editorial-grid">
            <article class="editorial-card editorial-primary"><span class="editorial-number">01</span><h2>Confirma requisitos</h2><p>Consulta los requisitos oficiales de la versión y el soporte del fabricante para tu modelo.</p></article>
            <article class="editorial-card"><span class="editorial-number">02</span><h2>Usa medios oficiales</h2><p>Crea el USB desde las herramientas de Microsoft y evita imágenes de origen desconocido.</p></article>
            <article class="editorial-card"><span class="editorial-number">03</span><h2>Actualiza y verifica</h2><p>Instala actualizaciones y confirma que red, audio, pantalla y almacenamiento funcionan correctamente.</p></article>
        </div>
        <div class="content-callout"><span class="callout-index">GUÍA RECOMENDADA</span><h2>Preparar e instalar Windows 11</h2><p>Una lista de comprobación desde el respaldo hasta el primer inicio.</p><x-boton-ui :href="route('guides.show', 'instalar-windows-11')">Abrir guía <span>→</span></x-boton-ui></div>
    </section>
@endsection
