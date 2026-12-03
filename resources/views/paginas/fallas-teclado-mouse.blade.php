@extends('plantillas.principal')
@section('title', 'Teclado o mouse no responde — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Diagnóstico' => route('pages.diagnostics'), 'Teclado y mouse' => null]" />
        <x-encabezado-pagina eyebrow="PERIFÉRICOS" title="Revisa un teclado o mouse que no responde." description="Aísla el problema con pruebas sencillas antes de reemplazar el periférico o modificar controladores." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Comprueba la conexión</h2><p>Prueba otro puerto USB directo, revisa el receptor inalámbrico y confirma que el cable no esté dañado.</p></article>
            <article><span>02</span><h2>Revisa batería y encendido</h2><p>En dispositivos inalámbricos, cambia o carga la batería y verifica el interruptor del periférico.</p></article>
            <article><span>03</span><h2>Prueba otro dispositivo</h2><p>Conecta el periférico a otro equipo o prueba uno que funcione en la computadora afectada.</p></article>
            <article><span>04</span><h2>Revisa la configuración</h2><p>Comprueba el idioma del teclado, la conexión Bluetooth y las opciones de accesibilidad del sistema.</p></article>
        </div>
        <x-alerta type="warning">Si se derramó líquido sobre un teclado de portátil, apaga el equipo, desconéctalo y no apliques calor para secarlo.</x-alerta>
    </section>
@endsection
