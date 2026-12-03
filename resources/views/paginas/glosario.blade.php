@extends('plantillas.principal')
@section('title', 'Glosario técnico — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Glosario' => null]" />
        <x-encabezado-pagina eyebrow="PALABRAS DEL TALLER" title="Un lenguaje más claro." description="Conceptos básicos para entender las guías y conversar sobre tu equipo." />
        <dl class="glossary-list">
            <div><dt>BIOS / UEFI</dt><dd>Programa interno que inicializa los componentes y permite configurar el arranque del equipo.</dd></div>
            <div><dt>Disipador</dt><dd>Componente que transfiere calor desde el procesador hacia el aire o un sistema de refrigeración.</dd></div>
            <div><dt>Memoria RAM</dt><dd>Memoria de trabajo temporal que usa el sistema mientras ejecuta programas.</dd></div>
            <div><dt>NVMe</dt><dd>Protocolo de almacenamiento usado comúnmente por unidades SSD conectadas por PCI Express.</dd></div>
            <div><dt>Partición</dt><dd>Sección lógica de una unidad de almacenamiento; modificarla puede borrar datos.</dd></div>
            <div><dt>Zócalo</dt><dd>Conector de la placa base diseñado para un tipo específico de procesador.</dd></div>
            <div><dt>USB de arranque</dt><dd>Memoria preparada para iniciar un instalador o entorno de recuperación.</dd></div>
        </dl>
        <p class="fine-print">Los nombres y compatibilidades varían según el fabricante y el modelo.</p>
    </section>
@endsection
