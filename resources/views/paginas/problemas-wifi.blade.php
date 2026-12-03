@extends('plantillas.principal')
@section('title', 'Solucionar problemas de Wi-Fi — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Diagnóstico' => route('pages.diagnostics'), 'Wi-Fi' => null]" />
        <x-encabezado-pagina eyebrow="RED E INTERNET" title="Recupera la conexión Wi-Fi paso a paso." description="Primero determina si el problema está en la computadora, en la red inalámbrica o en el servicio de internet." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Comprueba otros dispositivos</h2><p>Si ninguno se conecta, revisa el router y consulta a tu proveedor antes de cambiar ajustes de la computadora.</p></article>
            <article><span>02</span><h2>Revisa el modo avión</h2><p>Confirma que el Wi-Fi esté activado, el modo avión desactivado y que la red seleccionada sea la correcta.</p></article>
            <article><span>03</span><h2>Reinicia con cuidado</h2><p>Reinicia la computadora y, si tienes autorización, apaga y vuelve a encender el router. No restaures su configuración de fábrica.</p></article>
            <article><span>04</span><h2>Revisa el controlador</h2><p>Si solo falla esa computadora, consulta el soporte oficial del fabricante para el adaptador de red.</p></article>
        </div>
        <x-alerta type="warning">No compartas la contraseña de tu red ni la introduzcas en programas de diagnóstico de sitios desconocidos.</x-alerta>
    </section>
@endsection
