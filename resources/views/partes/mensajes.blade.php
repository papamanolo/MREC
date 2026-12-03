@if (session('success'))
    <div class="container flash-wrap">
        <x-alerta type="success">{{ session('success') }}</x-alerta>
    </div>
@endif
@if (session('error'))
    <div class="container flash-wrap">
        <x-alerta type="error">{{ session('error') }}</x-alerta>
    </div>
@endif
@if ($errors->any())
    <div class="container flash-wrap">
        <x-alerta type="error">
            <strong>Hay algunos datos que revisar.</strong>
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alerta>
    </div>
@endif
