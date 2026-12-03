<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Ejecuta el sembrado de los usuarios de prueba del resort.
     */
    public function run(): void
    {
        // Usuario administrador mayor de edad
        User::query()->updateOrCreate(
            ['email' => 'admin@resort.test'],
            [
                'name' => 'Director del Resort',
                'password' => 'password',
                'is_admin' => true,
                'age' => 35,
            ],
        );

        // Usuario normal mayor de edad
        User::query()->updateOrCreate(
            ['email' => 'adulto@resort.test'],
            [
                'name' => 'Cliente Adulto',
                'password' => 'password',
                'is_admin' => false,
                'age' => 25,
            ],
        );

        // Usuario normal menor de edad
        User::query()->updateOrCreate(
            ['email' => 'menor@resort.test'],
            [
                'name' => 'Cliente Menor',
                'password' => 'password',
                'is_admin' => false,
                'age' => 16,
            ],
        );
    }
}
