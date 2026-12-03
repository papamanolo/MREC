@extends('plantillas.principal')
@section('title', 'Diagnóstico de pantalla azul — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Diagnóstico' => route('pages.diagnostics'), 'Pantalla azul' => null]" />
        <x-encabezado-pagina eyebrow="ERRORES DEL SISTEMA" title="Entiende y revisa una pantalla azul." description="El código de detención y el momento en que aparece ayudan a encontrar la causa. Evita reinstalar el sistema antes de proteger tus archivos." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Anota el código</h2><p>Fotografía o escribe el mensaje de detención y cuándo ocurrió.</p></article>
            <article><span>02</span><h2>Recuerda cambios recientes</h2><p>Considera actualizaciones, controladores, dispositivos o componentes añadidos recientemente.</p></article>
            <article><span>03</span><h2>Prueba lo básico</h2><p>Desconecta accesorios externos y reinicia una vez. Si el error se repite, anota el resultado.</p></article>
            <article><span>04</span><h2>Usa opciones oficiales</h2><p>Consulta el soporte del fabricante y, si el sistema lo permite, inicia en modo seguro para respaldar datos.</p></article>
        </div>
        <x-alerta type="warning">No instales controladores de sitios desconocidos ni borres particiones para intentar corregir un error sin una copia de seguridad.</x-alerta>
        <div class="page-cta"><x-boton-ui :href="route('pages.copia_seguridad')">Preparar una copia de seguridad</x-boton-ui></div>
    </section>
@endsection
