<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ==========================================
// Zonas públicas (acceso libre para todos)
// ==========================================
Route::view('/', 'home')->name('home');
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

// Rutas POST para procesar el inicio de sesión y registro del formulario
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// ==========================================
// Zonas privadas (protegidas por middlewares)
// ==========================================
Route::middleware('check.auth')->group(function (): void {
    // Habitación del cliente: protegida únicamente por el middleware de autenticación
    Route::view('/panel', 'panel-usuario')->name('panel');

    // Sala de juegos: protegida por autenticación y control de mayoría de edad (+18)
    Route::view('/casino', 'casino')
        ->middleware('check.age')
        ->name('casino');

    // Oficina de dirección: protegida por autenticación y rol de administrador
    Route::view('/admin', 'panel-admin')
        ->middleware('check.admin')
        ->name('admin');

    // Cierre de sesión para usuarios autenticados
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
