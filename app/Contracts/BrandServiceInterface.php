<?php

namespace App\Contracts;

use App\Models\CarBrand;

interface BrandServiceInterface
{
    public function all();

    public function find(CarBrand $brand);

    public function create(array $data);

    public function update(CarBrand $brand, array $data);

    public function delete(CarBrand $brand);
}
