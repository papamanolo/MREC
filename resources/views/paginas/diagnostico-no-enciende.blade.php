@extends('plantillas.principal')
@section('title', 'Computadora que no enciende — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Diagnóstico' => route('pages.diagnostics'), 'No enciende' => null]" />
        <x-encabezado-pagina eyebrow="DIAGNÓSTICO INICIAL" title="Diagnostica una computadora que no enciende." description="Empieza por las señales externas. No abras la fuente de alimentación ni trabajes con el equipo conectado." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Comprueba la toma eléctrica</h2><p>Prueba el enchufe con otro dispositivo y revisa que el cable esté firme en ambos extremos.</p></article>
            <article><span>02</span><h2>Observa las señales</h2><p>Anota si hay luces, ventiladores, pitidos o una imagen breve en pantalla.</p></article>
            <article><span>03</span><h2>Revisa cargador o interruptor</h2><p>En portátiles, utiliza un cargador compatible. En equipos de escritorio, revisa el interruptor externo de la fuente.</p></article>
            <article><span>04</span><h2>Desconecta accesorios</h2><p>Apaga y desconecta el equipo antes de retirar dispositivos USB y probar de nuevo.</p></article>
        </div>
        <x-alerta type="warning">Si percibes olor a quemado, chispas o líquido derramado, desconecta la corriente si puedes hacerlo sin riesgo y solicita asistencia técnica.</x-alerta>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('pages.primer_arranque')">Revisar el primer arranque después de una reparación</x-boton-ui></div>
    </section>
@endsection
