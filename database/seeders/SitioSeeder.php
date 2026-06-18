<?php

namespace Database\Seeders;

use App\Models\Sitio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SitioSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Usuario Demo',
                'password' => Hash::make('password'),
            ]
        );

        $sitios = [
            [
                'titulo' => 'Laravel',
                'url' => 'https://laravel.com',
                'categoria' => 'Educación',
                'descripcion' => 'Documentación oficial de Laravel.',
                'destacado' => true,
            ],
            [
                'titulo' => 'PHP',
                'url' => 'https://www.php.net',
                'categoria' => 'Educación',
                'descripcion' => 'Sitio oficial del lenguaje PHP.',
                'destacado' => false,
            ],
            [
                'titulo' => 'GitHub',
                'url' => 'https://github.com',
                'categoria' => 'Herramientas',
                'descripcion' => 'Plataforma para alojar repositorios Git.',
                'destacado' => true,
            ],
            [
                'titulo' => 'PostgreSQL',
                'url' => 'https://www.postgresql.org',
                'categoria' => 'Herramientas',
                'descripcion' => 'Base de datos relacional utilizada en el proyecto.',
                'destacado' => false,
            ],
        ];

        foreach ($sitios as $sitio) {
            $user->sitios()->firstOrCreate(
                ['url' => $sitio['url']],
                $sitio
            );
        }
    }
}