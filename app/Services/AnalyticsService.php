<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Dosen;
use App\Models\Enrollment;
use App\Models\ProgramStudy;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function __construct(
        private DomainResolver $resolver
    ) {}

    public function getDashboardOverview(): array
    {
        return [
            'students' => Student::count(),
            'dosens' => Dosen::count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
        ];
    }

    public function getStudentsPerProgramStudy(): array
    {
        return ProgramStudy::withCount('students')
            ->orderByDesc('students_count')
            ->pluck('students_count', 'name')
            ->toArray();
    }

    public function getEnrollmentsByStatus(): array
    {
        return Enrollment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getStudentsPerAcademicYear(): array
    {
        return AcademicYear::withCount('students')
            ->orderBy('year')
            ->pluck('students_count', 'year')
            ->toArray();
    }

    public function getTopDosenNames(): array
    {
        return Dosen::withCount('courses')
            ->orderByDesc('courses_count')
            ->take(5)
            ->get()
            ->map(fn (Dosen $d) => trim("{$d->first_name} {$d->last_name}"))
            ->values()
            ->toArray();
    }

    public function getTopDosenByCourses(): array
    {
        return Dosen::withCount('courses')
            ->orderByDesc('courses_count')
            ->take(5)
            ->get()
            ->mapWithKeys(fn (Dosen $d) => [trim("{$d->first_name} {$d->last_name}") => $d->courses_count])
            ->toArray();
    }

    public function getEnrollmentsByMonth(): array
    {
        $rows = Enrollment::select(
                DB::raw("strftime('%Y-%m', created_at) as month"),
                DB::raw('count(*) as count'),
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return $rows->pluck('count', 'month')->toArray();
    }

    public function getOverview(): array
    {
        $domains = Domain::where('status', 'active')->get();
        $stats = [];
        $totals = [
            'students' => 0,
            'dosens' => 0,
            'courses' => 0,
            'enrollments' => 0,
        ];

        foreach ($domains as $domain) {
            $domainStats = $this->getDomainStats($domain);
            $stats[$domain->slug] = $domainStats;

            foreach ($totals as $key => $value) {
                $totals[$key] += $domainStats[$key] ?? 0;
            }
        }

        return [
            'total_domains' => $domains->count(),
            'totals' => $totals,
            'domains' => $stats,
        ];
    }

    public function getDomainStats(Domain $domain): array
    {
        try {
            $conn = $this->resolver->buildConnection($domain);

            return [
                'domain' => $domain->slug,
                'students' => $this->getTableCount($conn, 'students'),
                'dosens' => $this->getTableCount($conn, 'dosens'),
                'courses' => $this->getTableCount($conn, 'courses'),
                'enrollments' => $this->getTableCount($conn, 'enrollments'),
                'program_studies' => $this->getTableCount($conn, 'program_studies'),
                'academic_years' => $this->getTableCount($conn, 'academic_years'),
            ];
        } catch (\Exception $e) {
            return [
                'domain' => $domain->slug,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getStudentAnalytics(): array
    {
        $domains = Domain::where('status', 'active')->get();
        $analytics = [];

        foreach ($domains as $domain) {
            try {
                $conn = $this->resolver->buildConnection($domain);

                $genderStats = $conn->table('students')
                    ->select('gender', DB::raw('count(*) as count'))
                    ->groupBy('gender')
                    ->get()
                    ->pluck('count', 'gender');

                $programStats = $conn->table('students')
                    ->join('program_studies', 'students.program_study_id', '=', 'program_studies.id')
                    ->select('program_studies.name', DB::raw('count(*) as count'))
                    ->groupBy('program_studies.name')
                    ->get()
                    ->pluck('count', 'name');

                $analytics[$domain->slug] = [
                    'total' => $conn->table('students')->count(),
                    'by_gender' => $genderStats,
                    'by_program' => $programStats,
                ];
            } catch (\Exception $e) {
                $analytics[$domain->slug] = ['error' => $e->getMessage()];
            }
        }

        return $analytics;
    }

    private function getTableCount($conn, string $table): int
    {
        try {
            return $conn->table($table)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }
}
