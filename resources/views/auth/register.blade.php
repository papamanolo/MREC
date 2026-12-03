@extends('plantillas.principal')
@section('title', 'Crear cuenta — MREC')
@section('content')
    <section class="container auth-wrap">
        <div class="auth-card">
            <x-marca />
            <x-etiqueta-superior>ÚNETE AL TALLER DIGITAL</x-etiqueta-superior>
            <h1>Crea tu cuenta.</h1>
            <p>Regístrate para tener una cuenta en MREC. El registro no concede acceso a la administración.</p>
            <form method="POST" action="{{ route('register.store') }}" class="stack-form">
                @csrf
                <label for="name">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
                <label for="password_confirmation">Confirma tu contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                <x-boton-ui type="submit">Crear cuenta <span aria-hidden="true">→</span></x-boton-ui>
            </form>
            <p class="auth-register-prompt">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
            <a class="quiet-link auth-back" href="{{ route('home') }}">← Volver al sitio</a>
        </div>
    </section>
@endsection
