@extends('plantillas.principal')
@section('title', 'Equipo con sobrecalentamiento — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Mantenimiento' => route('pages.maintenance'), 'Sobrecalentamiento' => null]" />
        <x-encabezado-pagina eyebrow="TEMPERATURA Y VENTILACIÓN" title="Controla el sobrecalentamiento del equipo." description="Un ventilador ruidoso, apagados inesperados o una superficie muy caliente pueden indicar que el equipo necesita atención." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Reduce la carga</h2><p>Cierra tareas exigentes y coloca el equipo sobre una superficie firme que no cubra las rejillas.</p></article>
            <article><span>02</span><h2>Revisa la ventilación</h2><p>Comprueba que las entradas y salidas de aire no estén bloqueadas por polvo u objetos.</p></article>
            <article><span>03</span><h2>Escucha los ventiladores</h2><p>Observa si giran y si hay ruidos nuevos. No introduzcas objetos en las rejillas.</p></article>
            <article><span>04</span><h2>Registra cuándo ocurre</h2><p>Anota si el calor aparece al iniciar, durante una tarea concreta o incluso en reposo.</p></article>
        </div>
        <x-alerta type="warning">Si el equipo se apaga repetidamente por temperatura, deja que se enfríe y no continúes usando componentes internos hasta identificar la causa.</x-alerta>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('pages.limpieza_fisica')">Ver cómo limpiar el equipo con seguridad</x-boton-ui></div>
    </section>
@endsection
