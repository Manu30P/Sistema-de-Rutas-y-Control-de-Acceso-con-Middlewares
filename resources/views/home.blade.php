@extends('layouts.resort')

@section('title', 'Bienvenido al Resort Digital')

@section('content')
    {{-- Pantalla principal pública de bienvenida al resort --}}
    <h1>Bienvenido al Resort Digital</h1>
    <p>
        Explora nuestras instalaciones desde esta recepción pública. Puedes acceder libremente a la pantalla de inicio,
        al formulario de acceso o al registro de nuevos huéspedes.
    </p>
    <p>
        Las zonas privadas del complejo (tu habitación en <strong>/panel</strong>, el <strong>/casino</strong> para adultos
        y la oficina de dirección en <strong>/admin</strong>) están protegidas por nuestros porteros virtuales (middlewares).
    </p>
@endsection
