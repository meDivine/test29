<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 */
class CarBrand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Множество моделей у бренда
     *
     * @return HasMany
     */
    public function models(): HasMany
    {
        return $this->hasMany(CarModel::class);
    }

    /**
     * Множество автомобилей у бренда
     *
     * @return HasMany
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
