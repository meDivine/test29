<?php

namespace App\Services;

use App\Contracts\CarServiceInterface;
use App\Models\Car;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class CarService implements CarServiceInterface
{
    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return Car::with(['brand', 'model'])
            ->where('user_id', Auth::id())
            ->get();
    }

    /**
     * @param  Car  $car
     * @return Car
     */
    public function find(Car $car): Car
    {
        return $car->load(['brand', 'model']);
    }

    /**
     * @param  array  $data
     * @return Car
     */
    public function create(array $data): Car
    {
        $car = Car::query()->create($data);

        return $car->load(['brand', 'model']);
    }

    /**
     * @param  Car  $car
     * @param  array  $data
     * @return Car
     */
    public function update(Car $car, array $data): Car
    {
        $car->update($data);

        return $car->load(['brand', 'model']);
    }

    /**
     * @param  Car  $car
     * @return void
     */
    public function delete(Car $car): void
    {
        $car->delete();
    }
}
