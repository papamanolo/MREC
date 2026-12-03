@extends('plantillas.principal')
@section('title', 'Copias de seguridad antes de reparar — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Lista de revisión' => route('pages.checklist'), 'Copia de seguridad' => null]" />
        <x-encabezado-pagina eyebrow="PROTEGE TUS DATOS" title="Haz una copia de seguridad antes de reparar." description="Una copia sirve si puedes restaurar tus archivos. Guarda lo importante antes de cambiar piezas, instalar un sistema o investigar un fallo." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Elige lo importante</h2><p>Reúne documentos, fotografías, proyectos y otros archivos personales que no quieras perder.</p></article>
            <article><span>02</span><h2>Guarda más de una copia</h2><p>Usa un destino externo o un servicio de almacenamiento confiable; para archivos críticos, conserva una segunda copia separada.</p></article>
            <article><span>03</span><h2>Comprueba los archivos</h2><p>Abre algunos documentos desde la copia y confirma que las carpetas necesarias estén completas.</p></article>
            <article><span>04</span><h2>Protege la privacidad</h2><p>Usa una cuenta propia y activa cifrado o contraseña cuando el dispositivo de respaldo contenga información sensible.</p></article>
        </div>
        <x-alerta>Las herramientas de sincronización no siempre sustituyen una copia independiente: un borrado puede sincronizarse también.</x-alerta>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('pages.recuperar_archivos')">Qué hacer si ya perdiste archivos</x-boton-ui></div>
    </section>
@endsection
