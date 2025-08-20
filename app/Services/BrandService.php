<?php

namespace App\Services;

use App\Contracts\BrandServiceInterface;
use App\Models\CarBrand;
use Illuminate\Database\Eloquent\Collection;

class BrandService implements BrandServiceInterface
{
    /**
     * Получить все бренды
     *
     * @return Collection
     */
    public function all(): Collection
    {
        return CarBrand::all();
    }

    /**
     * Получить один бренд
     *
     * @param  CarBrand  $brand
     * @return CarBrand
     */
    public function find(CarBrand $brand): CarBrand
    {
        return $brand;
    }

    /**
     * Создать бренд
     *
     * @param  array  $data
     * @return CarBrand
     */
    public function create(array $data): CarBrand
    {
        return CarBrand::query()->create($data);
    }

    /**
     * Обновить бренд
     *
     * @param  CarBrand  $brand
     * @param  array  $data
     * @return CarBrand
     */
    public function update(CarBrand $brand, array $data): CarBrand
    {
        $brand->update($data);

        return $brand;
    }

    /**
     * Удалить бренд
     *
     * @param  CarBrand  $brand
     */
    public function delete(CarBrand $brand): void
    {
        $brand->delete();
    }
}
