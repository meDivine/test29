<?php

namespace App\Contracts;

use App\Models\CarModel;

interface CarModelServiceInterface
{
    public function all();

    public function find(CarModel $model);

    public function create(array $data);

    public function update(CarModel $model, array $data);

    public function delete(CarModel $model);
}
