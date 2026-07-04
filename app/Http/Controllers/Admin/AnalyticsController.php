<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    public function index(AnalyticsService $analytics)
    {
        $overview = $analytics->getDashboardOverview();
        $studentsPerProgram = $analytics->getStudentsPerProgramStudy();
        $enrollmentsByStatus = $analytics->getEnrollmentsByStatus();
        $studentsPerYear = $analytics->getStudentsPerAcademicYear();
        $topDosenNames = $analytics->getTopDosenNames();
        $topDosenByCourses = $analytics->getTopDosenByCourses();
        $enrollmentsByMonth = $analytics->getEnrollmentsByMonth();

        return view('admin.analytics.index', compact(
            'overview',
            'studentsPerProgram',
            'enrollmentsByStatus',
            'studentsPerYear',
            'topDosenNames',
            'topDosenByCourses',
            'enrollmentsByMonth',
        ));
    }
}
