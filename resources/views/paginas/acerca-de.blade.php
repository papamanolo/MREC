@extends('plantillas.principal')
@section('title', 'Acerca de MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Acerca del proyecto' => null]" />
        <x-encabezado-pagina eyebrow="EL TALLER DIGITAL" title="Aprender a reparar, sin complicarlo." description="MREC organiza conocimientos de mantenimiento y reparación en pasos claros para estudiantes y personas curiosas." />
        <div class="about-panel">
            <span class="about-mark"><x-marca /></span>
            <div><h2>Un proyecto para entender tu equipo.</h2><p>Las guías priorizan la seguridad, la documentación del fabricante y el respaldo de los datos. El objetivo es que cada persona pueda aprender cuándo una tarea es sencilla y cuándo conviene pedir ayuda técnica.</p><p>El contenido es educativo y general; las especificaciones cambian entre modelos.</p><x-boton-ui variant="outline" :href="route('guides.index')">Explorar las guías</x-boton-ui></div>
        </div>
    </section>
@endsection
