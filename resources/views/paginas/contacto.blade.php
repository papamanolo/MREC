@extends('plantillas.principal')
@section('title', 'Contacto — MREC')
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Contacto' => null]" />
        <x-encabezado-pagina eyebrow="HABLEMOS DE TECNOLOGÍA" title="¿Tienes una idea o una corrección?" description="MREC es un proyecto educativo local. Puedes revisar las guías existentes o consultar con el administrador del sitio para proponer mejoras." />
        <div class="contact-grid">
            <article class="contact-card"><span class="feature-icon">⌕</span><h2>¿Buscas una solución?</h2><p>Prueba el buscador y revisa la categoría relacionada con tu equipo.</p><x-boton-ui :href="route('guides.index')">Buscar en las guías</x-boton-ui></article>
            <article class="contact-card"><span class="feature-icon">✎</span><h2>¿Ya tienes una cuenta?</h2><p>Inicia sesión para acceder a las funciones disponibles para tu cuenta.</p><x-boton-ui variant="outline" :href="route('login')">Iniciar sesión</x-boton-ui></article>
        </div>
    </section>
@endsection
