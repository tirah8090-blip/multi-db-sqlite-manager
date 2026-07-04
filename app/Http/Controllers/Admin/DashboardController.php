<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Dosen;
use App\Models\Enrollment;
use App\Models\ProgramStudy;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDomains = Domain::count();
        $totalStudents = Student::count();
        $totalDosens = Dosen::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();

        return view('admin.dashboard', compact(
            'totalDomains',
            'totalStudents',
            'totalDosens',
            'totalCourses',
            'totalEnrollments'
        ));
    }
}
