@extends('layouts.resort')

@section('title', 'Iniciar sesión - Resort Digital')

@section('content')
    {{-- Formulario de inicio de sesión público --}}
    <h1>Iniciar sesión en el Resort</h1>
    <p>Introduce tus credenciales para acceder a tu habitación privada y al resto de áreas del complejo.</p>

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required>
        </div>

        <button type="submit" class="btn">Entrar al Resort</button>
    </form>

    {{-- Usuarios de prueba creados por el seeder para facilitar la verificación --}}
    <div class="alert-info">
        <strong>Cuentas de prueba (contraseña: <code>password</code>):</strong>
        <ul>
            <li>Administrador mayor de edad: <code>admin@resort.test</code> (35 años, admin)</li>
            <li>Cliente adulto: <code>adulto@resort.test</code> (25 años, cliente)</li>
            <li>Cliente menor de edad: <code>menor@resort.test</code> (16 años, cliente)</li>
        </ul>
    </div>
@endsection
