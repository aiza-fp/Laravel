<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'nombre' => 'Ordenagailua',
                'precio' => 899.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Mugikorra',
                'precio' => 599.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Tableta',
                'precio' => 349.50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Teklatua',
                'precio' => 49.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Sagua',
                'precio' => 19.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Monitorea',
                'precio' => 199.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Entzungailuak',
                'precio' => 79.90,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Inprimagailua',
                'precio' => 129.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Web kamera',
                'precio' => 59.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Disko gogorra',
                'precio' => 89.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
