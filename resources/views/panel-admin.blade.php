@extends('layouts.resort')

@section('title', 'Oficina de Dirección - Administración')

@section('content')
    {{-- Zona privada exclusiva para usuarios autenticados con rol de administrador --}}
    <h1>Oficina de Dirección</h1>
    <p>
        Bienvenido al panel de administración del resort, <strong>{{ auth()->user()->name }}</strong>.
    </p>
    <p>
        Esta sala está restringida exclusivamente al personal directivo con permisos de administrador.
    </p>
@endsection
