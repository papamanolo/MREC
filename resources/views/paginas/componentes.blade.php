@extends('plantillas.principal')
@section('title', 'Reparación de componentes — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Componentes' => null]" />
        <x-encabezado-pagina eyebrow="COMPONENTES Y REPARACIÓN" title="Conoce las piezas. Repara con calma." description="Identifica qué componente necesitas, confirma compatibilidad y trabaja con el equipo desconectado." />
        <div class="hardware-grid">
            <x-tarjeta-destacada title="Memoria RAM" description="Tipo, capacidad, ranuras y colocación correcta del módulo." :href="route('guides.show', 'cambiar-memoria-ram')" icon="▥" />
            <x-tarjeta-destacada title="Procesador" description="Compatibilidad del zócalo, la BIOS y el montaje del disipador." :href="route('guides.show', 'cambiar-procesador')" icon="▦" />
            <x-tarjeta-destacada title="Pasta térmica" description="Cuándo cambiarla y cómo volver a montar el disipador." :href="route('guides.show', 'cambiar-pasta-termica')" icon="◉" />
            <x-tarjeta-destacada title="Unidad SSD" description="Formato, interfaz y pasos de instalación." :href="route('guides.show', 'instalar-unidad-ssd')" icon="▤" />
            <x-tarjeta-destacada title="Compatibilidad" description="Confirma memoria, procesador, placa, almacenamiento y fuente." :href="route('pages.compatibilidad_componentes')" icon="⌕" />
            <x-tarjeta-destacada title="Primer arranque" description="Verifica el equipo con calma después de instalar una pieza." :href="route('pages.primer_arranque')" icon="✓" />
        </div>
        <x-alerta type="warning">No fuerces una pieza en su ranura. Si no coincide la muesca, el zócalo o el conector, revisa el manual del fabricante.</x-alerta>
    </section>
@endsection
