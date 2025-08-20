<?php

namespace App\Http\Controllers;

use App\Contracts\BrandServiceInterface;
use App\Models\CarBrand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function __construct(private readonly BrandServiceInterface $service) {}

    public function index(): JsonResponse
    {
        return response()->json($this->service->all());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|unique:brands,name',
        ]);

        return response()->json($this->service->create($data), 201);
    }

    public function show(CarBrand $brand): JsonResponse
    {
        return response()->json($this->service->find($brand));
    }

    public function update(Request $request, CarBrand $brand): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|unique:brands,name,'.$brand->id,
        ]);

        return response()->json($this->service->update($brand, $data));
    }

    public function destroy(CarBrand $brand): JsonResponse
    {
        $this->service->delete($brand);

        return response()->json(null, 204);
    }
}
