<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        Warehouse::create([
            'name' => 'Central Warehouse',
            'latitude' => '13.0827',
            'longitude' => '80.2707',
        ]);

        Warehouse::create([
            'name' => 'South Depot',
            'latitude' => '12.9716',
            'longitude' => '77.5946',
        ]);
    }
}
