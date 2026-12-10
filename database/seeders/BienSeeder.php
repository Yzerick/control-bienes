<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bien;

class BienSeeder extends Seeder
{
    public function run(): void
    {
        Bien::create([
            'codigo'       => 'BN-001',
            'nombre'       => 'Laptop Core i7',
            'descripcion'  => '16GB RAM, 512GB SSD',
            'modelo'       => 'ProBook 450',
            'estado'       => 'Disponible',
            'categoria_id' => 1,
            'marca_id'     => 1,
        ]);

        Bien::create([
            'codigo'       => 'BN-002',
            'nombre'       => 'Proyector Multimedia',
            'descripcion'  => '3600 lúmenes HDMI',
            'modelo'       => 'PowerLite E20',
            'estado'       => 'Disponible',
            'categoria_id' => 1,
            'marca_id'     => 3,
        ]);

        Bien::create([
            'codigo'       => 'BN-003',
            'nombre'       => 'Monitor 24 pulgadas',
            'descripcion'  => 'Full HD IPS',
            'modelo'       => 'ThinkVision',
            'estado'       => 'Disponible',
            'categoria_id' => 1,
            'marca_id'     => 2,
        ]);

        Bien::create([
            'codigo'       => 'BN-004',
            'nombre'       => 'Kit Teclado y Mouse',
            'descripcion'  => 'Inalámbrico USB',
            'modelo'       => 'MK270',
            'estado'       => 'Regular',
            'categoria_id' => 1,
            'marca_id'     => 4,
        ]);
    }
}
