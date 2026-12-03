@extends('plantillas.principal')
@section('title', 'Primer arranque después de reparar — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Componentes' => route('pages.hardware'), 'Primer arranque' => null]" />
        <x-encabezado-pagina eyebrow="COMPROBACIÓN FINAL" title="Comprueba el equipo después de una reparación." description="Antes de cerrar completamente el gabinete, realiza una revisión visual y un primer inicio controlado." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Revisa conexiones sin corriente</h2><p>Confirma que los cables estén firmes, no queden herramientas dentro y ninguna pieza esté forzada.</p></article>
            <article><span>02</span><h2>Confirma refrigeración y memoria</h2><p>Verifica que el ventilador del procesador esté conectado y los módulos de memoria bien asentados.</p></article>
            <article><span>03</span><h2>Observa el inicio</h2><p>Enciende el equipo y escucha sonidos inusuales; comprueba que la pantalla y los dispositivos básicos respondan.</p></article>
            <article><span>04</span><h2>Valida el sistema</h2><p>Comprueba que el firmware detecte las piezas nuevas y observa temperaturas y estabilidad durante unos minutos.</p></article>
        </div>
        <x-alerta type="warning">Si aparece humo, olor a quemado, chispas o un ruido fuerte, apaga el equipo y desconéctalo antes de continuar.</x-alerta>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('pages.checklist')">Abrir lista mensual de revisión</x-boton-ui></div>
    </section>
@endsection
