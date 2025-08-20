<?php

namespace App\Services;

use App\Contracts\CarModelServiceInterface;
use App\Models\CarModel;
use Illuminate\Database\Eloquent\Collection;

class CarModelService implements CarModelServiceInterface
{
    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return CarModel::with('brand')->get();
    }

    /**
     * @param  CarModel  $model
     * @return CarModel
     */
    public function find(CarModel $model): CarModel
    {
        return $model->load('brand');
    }

    /**
     * @param  array  $data
     * @return CarModel
     */
    public function create(array $data): CarModel
    {
        $model = CarModel::query()->create($data);

        return $model->load('brand');
    }

    /**
     * @param  CarModel  $model
     * @param  array  $data
     * @return CarModel
     */
    public function update(CarModel $model, array $data): CarModel
    {
        $model->update($data);

        return $model->load('brand');
    }

    /**
     * @param  CarModel  $model
     * @return void
     */
    public function delete(CarModel $model): void
    {
        $model->delete();
    }
}
