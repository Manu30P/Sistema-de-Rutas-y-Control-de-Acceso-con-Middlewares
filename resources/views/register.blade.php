@extends('layouts.resort')

@section('title', 'Registro - Resort Digital')

@section('content')
    {{-- Formulario de registro de cuentas públicas --}}
    <h1>Registro de Huéspedes</h1>
    <p>Crea una nueva cuenta de cliente indicando tu nombre, correo, edad y contraseña.</p>

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field">
            <label for="name">Nombre completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="field">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="field">
            <label for="age">Edad</label>
            <input id="age" type="number" name="age" min="1" max="120" value="{{ old('age') }}" required>
        </div>

        <div class="field">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required>
        </div>

        <button type="submit" class="btn">Crear cuenta</button>
    </form>
@endsection
