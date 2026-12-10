<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::create(['nombre' => 'Equipos de Cómputo', 'descripcion' => 'Laptops, computadoras y monitores']);
        Categoria::create(['nombre' => 'Audiovisual', 'descripcion' => 'Proyectores, pantallas y sonido']);
        Categoria::create(['nombre' => 'Mobiliario', 'descripcion' => 'Escritorios, sillas y estantes']);
        Categoria::create(['nombre' => 'Periféricos', 'descripcion' => 'Teclados, mouse e impresoras']);
    }
}
