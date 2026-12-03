@extends('plantillas.principal')
@section('title', 'Lista mensual de revisión — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Lista mensual de revisión' => null]" />
        <x-encabezado-pagina eyebrow="RUTINA MENSUAL" title="Pequeñas revisiones, grandes beneficios." description="Marca cada tarea a medida que la completes. Las casillas se reinician al recargar la página." />
        <div class="checklist-panel checklist-page">
            <x-elemento-lista title="Actualizaciones" description="Revisa el sistema operativo y las aplicaciones." />
            <x-elemento-lista title="Copia de seguridad" description="Confirma la fecha y abre un archivo de prueba." />
            <x-elemento-lista title="Almacenamiento" description="Revisa el espacio libre y los avisos del disco." />
            <x-elemento-lista title="Ventilación" description="Mantén despejadas las rejillas de entrada y salida de aire." />
            <x-elemento-lista title="Cables y periféricos" description="Busca cables flojos, desgaste o conectores dañados." />
            <x-elemento-lista title="Registro de cambios" description="Anota errores, ruidos o cambios de rendimiento." />
        </div>
        <x-encabezado-seccion title="Protege tus archivos" description="Prepara un respaldo antes de instalar, limpiar o reparar el equipo." />
        <div class="hardware-grid">
            <x-tarjeta-destacada title="Crear una copia de seguridad" description="Organiza copias en más de un lugar y comprueba que puedas restaurarlas." :href="route('pages.copia_seguridad')" icon="▤" />
            <x-tarjeta-destacada title="Recuperar archivos" description="Qué hacer si borraste archivos o el disco presenta errores." :href="route('pages.recuperar_archivos')" icon="↻" />
        </div>
        <p class="fine-print">Esta lista es una ayuda general. Sigue siempre la documentación específica de tu dispositivo.</p>
    </section>
@endsection
