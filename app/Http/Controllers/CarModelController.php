<?php

namespace App\Http\Controllers;

use App\Contracts\CarModelServiceInterface;
use App\Models\CarModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public function __construct(private readonly CarModelServiceInterface $service) {}

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json($this->service->all());
    }

    /**
     * @param  CarModel  $carModel
     * @return JsonResponse
     */
    public function show(CarModel $carModel): JsonResponse
    {
        return response()->json($this->service->find($carModel));
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'brand_id' => 'required|exists:brands,id',
        ]);

        return response()->json($this->service->create($data), 201);
    }

    /**
     * @param  Request  $request
     * @param  CarModel  $carModel
     * @return JsonResponse
     */
    public function update(Request $request, CarModel $carModel): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'brand_id' => 'required|exists:brands,id',
        ]);

        return response()->json($this->service->update($carModel, $data));
    }

    /**
     * @param  CarModel  $carModel
     * @return JsonResponse
     */
    public function destroy(CarModel $carModel): JsonResponse
    {
        $this->service->delete($carModel);

        return response()->json(null, 204);
    }
}
