<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ubicacion;

class UbicacionSeeder extends Seeder
{
    public function run(): void
    {
        Ubicacion::create(['nombre' => 'Laboratorio de Cómputo 1', 'descripcion' => 'Primer piso']);
        Ubicacion::create(['nombre' => 'Dirección Académica', 'descripcion' => 'Pabellón administrativo']);
        Ubicacion::create(['nombre' => 'Aula 201', 'descripcion' => 'Segundo piso']);
        Ubicacion::create(['nombre' => 'Almacén Central', 'descripcion' => 'Área de soporte técnico']);
    }
}
