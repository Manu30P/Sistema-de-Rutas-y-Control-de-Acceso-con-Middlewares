@extends('layouts.resort')

@section('title', 'Habitación del Cliente - Resort Digital')

@section('content')
    {{-- Zona privada básica para cualquier usuario autenticado --}}
    <h1>Habitación del Cliente</h1>
    <p>
        Bienvenido a tu habitación privada, <strong>{{ auth()->user()->name }}</strong>.
    </p>
    <p>
        Has superado el control de autenticación. Tu edad registrada es de
        <strong>{{ auth()->user()->age }} años</strong> y tu rol es
        <strong>{{ auth()->user()->is_admin ? 'Administrador' : 'Cliente normal' }}</strong>.
    </p>
@endsection
