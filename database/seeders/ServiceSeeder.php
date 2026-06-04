<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Service::create([
            'service_name' => 'cuci kiloan',
            'price' => 7000.00,
            'unit' => 'kg',
        ]);

        \App\Models\Service::create([
            'service_name' => 'cuci satuan',
            'price' => 15000.00,
            'unit' => 'pcs',
        ]);
    }
}
