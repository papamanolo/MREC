@extends('plantillas.principal')
@section('title', 'Iniciar sesión — MREC')
@section('content')
    <section class="container auth-wrap">
        <div class="auth-card">
            <x-marca />
            <x-etiqueta-superior>ACCESO A TU CUENTA</x-etiqueta-superior>
            <h1>Qué bueno verte.</h1>
            <p>Inicia sesión con el correo y la contraseña de tu cuenta.</p>
            <form method="POST" action="{{ route('login.store') }}" class="stack-form">
                @csrf
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
                <label class="remember-row"><input type="checkbox" name="remember" value="1"> Mantener la sesión iniciada</label>
                <x-boton-ui type="submit">Iniciar sesión <span aria-hidden="true">→</span></x-boton-ui>
            </form>
            <p class="auth-register-prompt">¿Aún no tienes cuenta? <a href="{{ route('register') }}">Crear una cuenta</a></p>
            <a class="quiet-link auth-back" href="{{ route('home') }}">← Volver al sitio</a>
        </div>
    </section>
@endsection
