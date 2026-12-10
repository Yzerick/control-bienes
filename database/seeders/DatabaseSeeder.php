<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Administrador', 'password' => bcrypt('12345678')]
        );

        $this->call([
            CategoriaSeeder::class,
            MarcaSeeder::class,
            UbicacionSeeder::class,
            BienSeeder::class,
            UsuarioSeeder::class,
        ]);
    }
}
