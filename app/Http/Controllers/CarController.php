<?php

namespace App\Http\Controllers;

use App\Contracts\CarServiceInterface;
use App\Models\Car;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function __construct(private readonly CarServiceInterface $service) {}

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json($this->service->all());
    }

    /**
     * @param  Car  $car
     * @return JsonResponse
     */
    public function show(Car $car): JsonResponse
    {
        return response()->json($this->service->find($car));
    }

    /**
     * user id для доп задания
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'required|exists:car_models,id',
            'year' => 'nullable|integer|min:1900|max:'.date('Y'),
            'mileage' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:50',
            'user_id' => 'nullable|exists:users,id',
        ]);

        return response()->json($this->service->create($data), 201);
    }

    /**
     * user id для доп задания
     *
     * @param  Request  $request
     * @param  Car  $car
     * @return JsonResponse
     */
    public function update(Request $request, Car $car): JsonResponse
    {
        $data = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'required|exists:car_models,id',
            'year' => 'nullable|integer|min:1900|max:'.date('Y'),
            'mileage' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:50',
            'user_id' => 'nullable|exists:users,id',
        ]);

        return response()->json($this->service->update($car, $data));
    }

    /**
     * @param  Car  $car
     * @return JsonResponse
     */
    public function destroy(Car $car): JsonResponse
    {
        $this->service->delete($car);

        return response()->json(null, 204);
    }
}
