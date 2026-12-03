@extends('plantillas.principal')

@section('title', $guide->title.' — MREC')
@section('meta_description', $guide->excerpt)
@section('content')
    <section class="container page-wrap">
        <x-migas-pan :items="['Guías' => route('guides.index'), $guide->category->name => route('categories.show', $guide->category->slug), $guide->title => null]" />
        <div class="guide-detail-layout">
            <article class="guide-detail">
                <span class="card-category">{{ $guide->category->name }}</span>
                <h1>{{ $guide->title }}</h1>
                <p class="guide-lead">{{ $guide->introduction }}</p>
                <div class="detail-meta"><span>◷ {{ $guide->duration_minutes }} min</span><span>◈ {{ ucfirst($guide->level) }}</span><span>▤ {{ $guide->steps->count() }} pasos</span></div>
                @if ($guide->tools->isNotEmpty())
                    <section class="tools-panel">
                        <x-encabezado-seccion title="Ten a mano" description="Prepara estas herramientas antes de comenzar." />
                        <div class="tool-list">@foreach ($guide->tools as $tool)<x-ficha-herramienta :tool="$tool" />@endforeach</div>
                    </section>
                @endif
                <section class="steps-panel">
                    <x-encabezado-seccion title="Vamos paso a paso" description="Lee cada instrucción completa antes de continuar." />
                    @forelse ($guide->steps as $step)
                        <x-paso-guia :step="$step" />
                    @empty
                        <x-estado-vacio title="Guía en preparación" message="Aún no hay pasos disponibles." />
                    @endforelse
                </section>
                <x-alerta type="warning">Si algo no coincide con tu equipo, detente y consulta el manual del fabricante antes de continuar.</x-alerta>
            </article>
            <aside class="guide-rail">
                <div class="rail-card"><x-etiqueta-superior>ANTES DE EMPEZAR</x-etiqueta-superior><h2>Un buen diagnóstico evita una mala reparación.</h2><p>Respalda tus archivos y trabaja con el equipo desconectado cuando manipules componentes internos.</p><a class="text-link" href="{{ route('pages.safety') }}">Ver seguridad <span>↗</span></a></div>
                <div class="rail-card rail-related"><x-etiqueta-superior>TE PUEDE SERVIR</x-etiqueta-superior><h2>Más en {{ $guide->category->name }}</h2>
                    @foreach ($relatedGuides as $related)
                        <a class="related-link" href="{{ route('guides.show', $related->slug) }}"><span>{{ $related->title }}</span><b>↗</b></a>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
@endsection
