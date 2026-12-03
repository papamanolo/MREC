@props(['title', 'description' => null, 'link' => null, 'linkText' => 'Ver todo'])

<div class="section-heading">
    <div>
        <h2>{{ $title }}</h2>
        @if ($description)<p>{{ $description }}</p>@endif
    </div>
    @if ($link)<a class="text-link" href="{{ $link }}">{{ $linkText }} <span aria-hidden="true">↗</span></a>@endif
</div>
