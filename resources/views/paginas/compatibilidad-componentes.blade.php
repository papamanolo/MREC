@extends('plantillas.principal')
@section('title', 'Compatibilidad de componentes — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Componentes' => route('pages.hardware'), 'Compatibilidad' => null]" />
        <x-encabezado-pagina eyebrow="ANTES DE COMPRAR" title="Comprueba la compatibilidad antes de comprar." description="Compara las especificaciones exactas de cada pieza con el manual y la lista de compatibilidad de la placa base." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Procesador y placa</h2><p>Confirma el zócalo, el chipset y que el fabricante admita ese procesador con la versión de BIOS instalada.</p></article>
            <article><span>02</span><h2>Memoria RAM</h2><p>Verifica la generación, el formato, la capacidad por módulo y los límites indicados para la placa o portátil.</p></article>
            <article><span>03</span><h2>Almacenamiento</h2><p>Comprueba si la ranura admite SATA o NVMe, el tamaño físico y si queda espacio para instalar la unidad.</p></article>
            <article><span>04</span><h2>Fuente, caja y refrigeración</h2><p>Revisa conectores, dimensiones, potencia recomendada y espacio para el sistema de enfriamiento.</p></article>
        </div>
        <x-alerta type="warning">No compres basándote solo en el nombre comercial. Revisa el modelo completo de la placa y la documentación del fabricante.</x-alerta>
        <div class="page-cta"><x-boton-ui :href="route('guides.show', 'cambiar-memoria-ram')">Ver guía para instalar memoria RAM</x-boton-ui></div>
    </section>
@endsection
