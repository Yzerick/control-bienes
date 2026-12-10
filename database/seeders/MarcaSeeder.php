<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Marca;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        Marca::create(['nombre' => 'HP']);
        Marca::create(['nombre' => 'Lenovo']);
        Marca::create(['nombre' => 'Dell']);
        Marca::create(['nombre' => 'Asus']);
        Marca::create(['nombre' => 'Acer']);
        Marca::create(['nombre' => 'Apple']);
        Marca::create(['nombre' => 'Epson']);
        Marca::create(['nombre' => 'Canon']);
        Marca::create(['nombre' => 'Brother']);
        Marca::create(['nombre' => 'Samsung']);
        Marca::create(['nombre' => 'LG']);
        Marca::create(['nombre' => 'Logitech']);
    }
}
