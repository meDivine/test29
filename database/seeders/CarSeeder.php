<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carsData = [
            ['brand' => 'Toyota', 'model' => 'Corolla', 'year' => 2018, 'mileage' => 50000, 'color' => 'White'],
            ['brand' => 'BMW', 'model' => 'X5', 'year' => 2020, 'mileage' => 20000, 'color' => 'Black'],
            ['brand' => 'Audi', 'model' => 'A6', 'year' => 2019, 'mileage' => 30000, 'color' => 'Blue'],
            ['brand' => 'Mercedes', 'model' => 'C-Class', 'year' => 2021, 'mileage' => 15000, 'color' => 'Silver'],
            ['brand' => 'Honda', 'model' => 'Civic', 'year' => 2017, 'mileage' => 60000, 'color' => 'Red'],
        ];

        foreach ($carsData as $data) {
            $brand = CarBrand::query()->where('name', $data['brand'])->first();
            $model = CarModel::query()->where('name', $data['model'])->where('brand_id', $brand->id)->first();
            $user = User::query()->inRandomOrder()->first();

            Car::query()->create([
                'brand_id' => $brand->id,
                'model_id' => $model->id,
                'year' => $data['year'],
                'mileage' => $data['mileage'],
                'color' => $data['color'],
                'user_id' => $user->id,
            ]);
        }
    }
}
