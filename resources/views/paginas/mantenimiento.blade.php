@extends('plantillas.principal')
@section('title', 'Mantenimiento preventivo — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Mantenimiento preventivo' => null]" />
        <x-encabezado-pagina eyebrow="CUIDADO DEL EQUIPO" title="Un poco de cuidado. Mucho más tiempo." description="El mantenimiento preventivo empieza con hábitos sencillos y revisiones periódicas, no con desmontar todo el equipo." />
        <div class="maintenance-grid">
            <article class="maintenance-card"><x-etiqueta-superior>CADA MES</x-etiqueta-superior><h2>Cuida el sistema</h2><ul class="tick-list"><li>Instala actualizaciones desde canales oficiales.</li><li>Verifica que tu respaldo reciente se pueda abrir.</li><li>Revisa espacio libre y alertas del sistema.</li><li>Comprueba el estado de la batería si es portátil.</li></ul></article>
            <article class="maintenance-card"><x-etiqueta-superior>CUANDO HAGA FALTA</x-etiqueta-superior><h2>Cuida el flujo de aire</h2><ul class="tick-list"><li>Mantén libres las rejillas de ventilación.</li><li>Escucha cambios en el ruido de los ventiladores.</li><li>Limpia superficies externas con el equipo apagado.</li><li>Abre el gabinete solo si sabes cómo hacerlo con seguridad.</li></ul></article>
        </div>
        <x-encabezado-seccion title="Limpieza segura y temperatura" description="Usa estas revisiones antes de desmontar o cambiar componentes." />
        <div class="hardware-grid">
            <x-tarjeta-destacada title="Limpieza física" description="Retira polvo con el equipo apagado, sin líquidos ni presión excesiva." :href="route('pages.limpieza_fisica')" icon="✳" />
            <x-tarjeta-destacada title="Sobrecalentamiento" description="Identifica señales de temperatura elevada y cuándo apagar el equipo." :href="route('pages.sobrecalentamiento')" icon="◉" />
        </div>
        <div class="content-callout"><span class="callout-index">GUÍA PASO A PASO</span><h2>Limpieza preventiva de escritorio</h2><p>Prepara el área de trabajo y retira el polvo sin dañar los ventiladores ni las conexiones.</p><x-boton-ui :href="route('guides.show', 'limpieza-preventiva-pc')">Ver la guía <span>→</span></x-boton-ui></div>
        <div class="page-cta"><x-boton-ui variant="outline" :href="route('guides.show', 'lista-mensual-mantenimiento')">Abrir la lista mensual de revisión</x-boton-ui></div>
    </section>
@endsection
