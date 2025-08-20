<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')
                ->constrained('car_brands')
                ->cascadeOnDelete();
            $table->foreignId('model_id')
                ->constrained('car_models')
                ->cascadeOnDelete();
            $table->year('year')->nullable()
                ->comment('Год выпуска');
            $table->unsignedInteger('mileage')
                ->nullable()->comment('Пробег');
            $table->string('color')
                ->nullable()
                ->comment('Цвет');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
