@extends('plantillas.principal')
@section('title', 'Recuperar archivos perdidos — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Lista de revisión' => route('pages.checklist'), 'Recuperar archivos' => null]" />
        <x-encabezado-pagina eyebrow="CUIDADO DE TUS DATOS" title="Actúa con cuidado para recuperar tus archivos." description="Si falta un archivo, evita escribir nuevos datos en la unidad hasta revisar la papelera, las copias disponibles y el estado del almacenamiento." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Deja de usar la unidad afectada</h2><p>Instalar programas o guardar archivos nuevos puede sobrescribir información que aún se podría recuperar.</p></article>
            <article><span>02</span><h2>Revisa papelera y respaldos</h2><p>Comprueba la papelera del sistema, el historial de archivos y tus copias externas o en la nube.</p></article>
            <article><span>03</span><h2>Evita guardar en el mismo disco</h2><p>Si utilizas una herramienta de recuperación confiable, guarda los resultados en otra unidad.</p></article>
            <article><span>04</span><h2>Busca ayuda ante fallas físicas</h2><p>Ruidos de clic, golpes, humedad o desconexiones repetidas requieren detener las pruebas y consultar a un especialista.</p></article>
        </div>
        <x-alerta type="warning">No formatees ni ejecutes reparaciones destructivas sobre la unidad original si esos archivos son importantes.</x-alerta>
        <div class="page-cta"><x-boton-ui :href="route('pages.copia_seguridad')">Preparar respaldos para el futuro</x-boton-ui></div>
    </section>
@endsection
