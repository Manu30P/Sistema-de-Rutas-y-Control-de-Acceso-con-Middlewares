<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Reiniciamos la base de datos en cada prueba para aislar los casos
uses(RefreshDatabase::class);

test('las rutas publicas son accesibles sin iniciar sesion', function (string $uri, string $vista) {
    $response = $this->get($uri);

    $response->assertOk()->assertViewIs($vista);
})->with([
    ['/', 'home'],
    ['/login', 'login'],
    ['/register', 'register'],
]);

test('los invitados son redirigidos al login al intentar entrar en zonas privadas', function (string $uri) {
    $response = $this->get($uri);

    $response->assertRedirect('/login');
})->with([
    ['/panel'],
    ['/casino'],
    ['/admin'],
]);

test('cualquier usuario autenticado puede acceder al panel de usuario', function () {
    $menor = User::factory()->minor()->create();

    $this->actingAs($menor)
        ->get('/panel')
        ->assertOk()
        ->assertViewIs('panel-usuario');
});

test('un menor de edad es redirigido al panel con mensaje de error al intentar entrar al casino', function () {
    $menor = User::factory()->minor()->create(['age' => 17]);

    $response = $this->actingAs($menor)->get('/casino');

    $response->assertRedirect('/panel');
    $response->assertSessionHas('error', 'Acceso denegado: Debes ser mayor de edad');
});

test('un usuario mayor de edad puede acceder al casino', function () {
    $adulto = User::factory()->create(['age' => 18]);

    $this->actingAs($adulto)
        ->get('/casino')
        ->assertOk()
        ->assertViewIs('casino');
});

test('un usuario normal recibe error 403 al intentar acceder al panel de administracion', function () {
    $usuarioNormal = User::factory()->create(['is_admin' => false, 'age' => 30]);

    $this->actingAs($usuarioNormal)
        ->get('/admin')
        ->assertForbidden();
});

test('un administrador puede acceder al panel de administracion', function () {
    $admin = User::factory()->admin()->create(['age' => 35]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertViewIs('panel-admin');
});

test('el seeder crea los tres usuarios de prueba requeridos', function () {
    $this->seed(UserSeeder::class);

    $admin = User::where('email', 'admin@resort.test')->first();
    $adulto = User::where('email', 'adulto@resort.test')->first();
    $menor = User::where('email', 'menor@resort.test')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->age)->toBeGreaterThanOrEqual(18);

    expect($adulto)->not->toBeNull()
        ->and($adulto->is_admin)->toBeFalse()
        ->and($adulto->age)->toBeGreaterThanOrEqual(18);

    expect($menor)->not->toBeNull()
        ->and($menor->is_admin)->toBeFalse()
        ->and($menor->age)->toBeLessThan(18);
});

test('un usuario puede iniciar sesion y cerrarla mediante los formularios', function () {
    $usuario = User::factory()->create([
        'email' => 'huesped@resort.test',
        'password' => 'secreto123',
        'age' => 22,
    ]);

    // Inicio de sesión correcto
    $this->post('/login', [
        'email' => 'huesped@resort.test',
        'password' => 'secreto123',
    ])->assertRedirect('/panel');

    $this->assertAuthenticatedAs($usuario);

    // Cierre de sesión
    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

test('el registro crea un cliente normal sin privilegios de administrador', function () {
    $response = $this->post('/register', [
        'name' => 'Nuevo Cliente',
        'email' => 'nuevo@resort.test',
        'age' => 20,
        'password' => 'clave1234',
        'is_admin' => true,
    ]);

    $response->assertRedirect('/panel');

    $registrado = User::where('email', 'nuevo@resort.test')->first();

    expect($registrado)->not->toBeNull()
        ->and($registrado->is_admin)->toBeFalse()
        ->and($registrado->age)->toBe(20);
});
