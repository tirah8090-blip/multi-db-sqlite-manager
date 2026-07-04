<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreDosenRequest;
use App\Http\Requests\Api\V1\UpdateDosenRequest;
use App\Http\Resources\Api\V1\DosenResource;
use App\Models\Dosen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $dosens = Dosen::paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => DosenResource::collection($dosens),
            'meta' => [
                'current_page' => $dosens->currentPage(),
                'last_page' => $dosens->lastPage(),
                'per_page' => $dosens->perPage(),
                'total' => $dosens->total(),
            ],
        ]);
    }

    public function store(StoreDosenRequest $request): JsonResponse
    {
        $dosen = Dosen::create($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new DosenResource($dosen),
        ], 201);
    }

    public function show(Dosen $dosen): JsonResponse
    {
        $dosen->load('courses');

        return response()->json([
            'status' => 'success',
            'data' => new DosenResource($dosen),
        ]);
    }

    public function update(UpdateDosenRequest $request, Dosen $dosen): JsonResponse
    {
        $dosen->update($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new DosenResource($dosen),
        ]);
    }

    public function destroy(Dosen $dosen): JsonResponse
    {
        $dosen->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Dosen deleted successfully',
        ]);
    }
}
