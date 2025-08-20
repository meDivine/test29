<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            'Toyota' => ['Corolla', 'Camry', 'RAV4'],
            'BMW' => ['X5', 'X3', '3 Series'],
            'Audi' => ['A4', 'A6', 'Q5'],
            'Mercedes' => ['C-Class', 'E-Class', 'GLE'],
            'Honda' => ['Civic', 'Accord', 'CR-V'],
        ];

        foreach ($models as $brandName => $modelNames) {
            $brand = CarBrand::query()->where('name', $brandName)->first();
            if (! $brand) {
                continue;
            }

            foreach ($modelNames as $modelName) {
                CarModel::query()->create([
                    'name' => $modelName,
                    'brand_id' => $brand->id,
                ]);
            }
        }
    }
}
