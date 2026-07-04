<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreProgramStudyRequest;
use App\Http\Requests\Api\V1\UpdateProgramStudyRequest;
use App\Http\Resources\Api\V1\ProgramStudyResource;
use App\Models\ProgramStudy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramStudyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $programStudies = ProgramStudy::paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => ProgramStudyResource::collection($programStudies),
            'meta' => [
                'current_page' => $programStudies->currentPage(),
                'last_page' => $programStudies->lastPage(),
                'per_page' => $programStudies->perPage(),
                'total' => $programStudies->total(),
            ],
        ]);
    }

    public function store(StoreProgramStudyRequest $request): JsonResponse
    {
        $programStudy = ProgramStudy::create($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new ProgramStudyResource($programStudy),
        ], 201);
    }

    public function show(ProgramStudy $programStudy): JsonResponse
    {
        $programStudy->load(['students', 'courses']);

        return response()->json([
            'status' => 'success',
            'data' => new ProgramStudyResource($programStudy),
        ]);
    }

    public function update(UpdateProgramStudyRequest $request, ProgramStudy $programStudy): JsonResponse
    {
        $programStudy->update($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new ProgramStudyResource($programStudy),
        ]);
    }

    public function destroy(ProgramStudy $programStudy): JsonResponse
    {
        $programStudy->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Program Study deleted successfully',
        ]);
    }
}
