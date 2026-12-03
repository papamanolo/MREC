@props(['title', 'description'])

<label class="checklist-item">
    <input type="checkbox">
    <span class="checkmark" aria-hidden="true"></span>
    <span><strong>{{ $title }}</strong><small>{{ $description }}</small></span>
</label>
