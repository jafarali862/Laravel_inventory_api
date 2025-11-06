<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Paracetamol 500mg',
            'base_price' => 50.00,
        ]);

        Product::create([
            'name' => 'Vitamin C 1000mg',
            'base_price' => 120.00,
        ]);
    }
}
