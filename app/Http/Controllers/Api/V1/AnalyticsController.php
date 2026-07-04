<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    public function overview(AnalyticsService $analytics): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $analytics->getOverview(),
        ]);
    }

    public function students(AnalyticsService $analytics): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $analytics->getStudentAnalytics(),
        ]);
    }
}
