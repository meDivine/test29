<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use Illuminate\Database\Seeder;

class CarBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'Toyota',
            'BMW',
            'Audi',
            'Mercedes',
            'Honda',
        ];

        foreach ($brands as $name) {
            CarBrand::query()->create(['name' => $name]);
        }
    }
}
