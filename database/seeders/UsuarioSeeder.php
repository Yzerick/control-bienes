<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'dni'          => '71234561',
            'nombre'       => 'Carlos',
            'apellido'     => 'Mendoza',
            'rol'          => 'Docente',
            'ubicacion_id' => 1,
        ]);

        Usuario::create([
            'dni'          => '71234562',
            'nombre'       => 'María',
            'apellido'     => 'Torres',
            'rol'          => 'Administrativo',
            'ubicacion_id' => 2,
        ]);

        Usuario::create([
            'dni'          => '71234563',
            'nombre'       => 'Luis',
            'apellido'     => 'Paredes',
            'rol'          => 'Auxiliar',
            'ubicacion_id' => 4,
        ]);
    }
}
