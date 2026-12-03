@props(['step'])

<article class="guide-step">
    <span class="step-number">{{ str_pad((string) $step->position, 2, '0', STR_PAD_LEFT) }}</span>
    <div class="step-copy">
        <h3>{{ $step->title }}</h3>
        <p>{{ $step->body }}</p>
        @if ($step->safety_note)<x-alerta type="warning">{{ $step->safety_note }}</x-alerta>@endif
    </div>
</article>
