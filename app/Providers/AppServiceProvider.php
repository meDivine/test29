<?php

namespace App\Providers;

use App\Contracts\BrandServiceInterface;
use App\Contracts\CarModelServiceInterface;
use App\Contracts\CarServiceInterface;
use App\Services\BrandService;
use App\Services\CarModelService;
use App\Services\CarService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BrandServiceInterface::class, BrandService::class);
        $this->app->bind(CarServiceInterface::class, CarService::class);
        $this->app->bind(CarModelServiceInterface::class, CarModelService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
