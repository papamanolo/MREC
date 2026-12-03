@extends('plantillas.principal')
@section('title', 'Limpieza física de la computadora — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Mantenimiento' => route('pages.maintenance'), 'Limpieza física' => null]" />
        <x-encabezado-pagina eyebrow="MANTENIMIENTO SEGURO" title="Limpia el equipo sin dañar sus componentes." description="La limpieza exterior regular ayuda a mantener libres las rejillas. Para abrir el gabinete, sigue el manual del modelo y trabaja sin corriente." />
        <div class="diagnostic-flow">
            <article><span>01</span><h2>Apaga y desconecta</h2><p>Apaga el equipo, desconecta cables y deja que las piezas calientes se enfríen.</p></article>
            <article><span>02</span><h2>Prepara el área</h2><p>Trabaja en una mesa despejada y evita alfombras o superficies que acumulen electricidad estática.</p></article>
            <article><span>03</span><h2>Limpia con suavidad</h2><p>Usa un paño suave y seco por fuera. Para el interior, utiliza herramientas apropiadas y sigue las indicaciones del fabricante.</p></article>
            <article><span>04</span><h2>Revisa antes de conectar</h2><p>Confirma que no queden objetos, cables sueltos ni humedad antes de cerrar y volver a conectar.</p></article>
        </div>
        <x-alerta type="warning">No rocíes líquidos dentro del equipo, no uses una aspiradora sobre la placa y evita hacer girar los ventiladores con aire a presión.</x-alerta>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('pages.safety')">Consultar medidas de seguridad</x-boton-ui></div>
    </section>
@endsection
