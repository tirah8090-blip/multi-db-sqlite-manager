<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAcademicYearRequest;
use App\Http\Requests\Api\V1\UpdateAcademicYearRequest;
use App\Http\Resources\Api\V1\AcademicYearResource;
use App\Models\AcademicYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $academicYears = AcademicYear::paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => AcademicYearResource::collection($academicYears),
            'meta' => [
                'current_page' => $academicYears->currentPage(),
                'last_page' => $academicYears->lastPage(),
                'per_page' => $academicYears->perPage(),
                'total' => $academicYears->total(),
            ],
        ]);
    }

    public function store(StoreAcademicYearRequest $request): JsonResponse
    {
        $academicYear = AcademicYear::create($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new AcademicYearResource($academicYear),
        ], 201);
    }

    public function show(AcademicYear $academicYear): JsonResponse
    {
        $academicYear->load('students');

        return response()->json([
            'status' => 'success',
            'data' => new AcademicYearResource($academicYear),
        ]);
    }

    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear): JsonResponse
    {
        $academicYear->update($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new AcademicYearResource($academicYear),
        ]);
    }

    public function destroy(AcademicYear $academicYear): JsonResponse
    {
        $academicYear->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Academic Year deleted successfully',
        ]);
    }
}
