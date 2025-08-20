<?php

namespace App\Contracts;

use App\Models\Car;

interface CarServiceInterface
{
    public function all();

    public function find(Car $car);

    public function create(array $data);

    public function update(Car $car, array $data);

    public function delete(Car $car);
}
