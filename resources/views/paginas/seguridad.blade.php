@extends('plantillas.principal')
@section('title', 'Seguridad antes de reparar — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Seguridad' => null]" />
        <x-encabezado-pagina eyebrow="PRIMERO, LO PRIMERO" title="Reparar seguro también es reparar bien." description="Una rutina breve reduce riesgos para ti, tus datos y los componentes del equipo." />
        <div class="safety-layout">
            <div class="checklist-panel">
                <x-elemento-lista title="Apaga y desconecta" description="Retira el cable de corriente y los periféricos antes de abrir el gabinete." />
                <x-elemento-lista title="Respalda tus datos" description="Comprueba que la copia de seguridad se pueda restaurar." />
                <x-elemento-lista title="Descarga la electricidad estática" description="Usa una pulsera antiestática o sigue las indicaciones del fabricante." />
                <x-elemento-lista title="Organiza tornillos y piezas" description="Usa recipientes pequeños y fotografía las conexiones." />
                <x-elemento-lista title="No trabajes con líquidos energizados" description="No apliques líquidos directamente sobre componentes electrónicos." />
            </div>
            <aside class="safety-note"><span class="safety-symbol">!</span><h2>Detente si algo no cuadra</h2><p>Una pieza que no encaja, olor a quemado, batería hinchada o contacto dañado requieren detener el trabajo y buscar asistencia técnica.</p></aside>
        </div>
    </section>
@endsection
