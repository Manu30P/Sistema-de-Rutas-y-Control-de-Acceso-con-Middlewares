@extends('layouts.resort')

@section('title', 'Casino del Resort - Solo Adultos')

@section('content')
    {{-- Zona privada exclusiva para usuarios autenticados mayores de 18 años --}}
    <h1>Casino del Resort</h1>
    <p>
        Bienvenido a la sala de juegos exclusiva para adultos, <strong>{{ auth()->user()->name }}</strong>.
    </p>
    <p>
        Has pasado tanto el control de autenticación como la verificación de mayoría de edad (+18).
    </p>
@endsection
