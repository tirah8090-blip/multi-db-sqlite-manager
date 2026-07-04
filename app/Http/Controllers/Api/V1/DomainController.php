<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreDomainRequest;
use App\Http\Requests\Api\V1\UpdateDomainRequest;
use App\Http\Resources\Api\V1\DomainResource;
use App\Models\Domain;
use App\Services\DomainResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class DomainController extends Controller
{
    public function __construct(
        private DomainResolver $resolver
    ) {}

    public function index(Request $request): JsonResponse
    {
        $domains = Domain::with('creator')->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => DomainResource::collection($domains),
            'meta' => [
                'current_page' => $domains->currentPage(),
                'last_page' => $domains->lastPage(),
                'per_page' => $domains->perPage(),
                'total' => $domains->total(),
            ],
        ]);
    }

    public function store(StoreDomainRequest $request): JsonResponse
    {
        $slug = $this->sanitizeSlug($request->slug);

        $this->resolver->ensureDomainDirectory();

        $domain = Domain::create([
            'slug' => $slug,
            'display_name' => $request->display_name,
            'created_by' => $request->user()->id,
            'metadata' => $request->metadata ?? null,
        ]);

        // Create SQLite file
        $dbPath = $this->resolver->getDbPath($domain);
        touch($dbPath);

        // Run migrations
        $this->migrateDomainDatabase($domain);

        return response()->json([
            'status' => 'success',
            'data' => new DomainResource($domain->load('creator')),
        ], 201);
    }

    public function show(Domain $domain): JsonResponse
    {
        $domain->load('creator');

        try {
            $stats = $this->resolver->getStats($domain);
        } catch (\Exception $e) {
            $stats = [];
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'domain' => new DomainResource($domain),
                'stats' => $stats,
            ],
        ]);
    }

    public function update(UpdateDomainRequest $request, Domain $domain): JsonResponse
    {
        $domain->update($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => new DomainResource($domain->load('creator')),
        ]);
    }

    public function destroy(Domain $domain): JsonResponse
    {
        // Delete the SQLite file
        $dbPath = $this->resolver->getDbPath($domain);
        if (file_exists($dbPath)) {
            unlink($dbPath);
            // Also delete WAL and SHM files
            @unlink($dbPath . '-wal');
            @unlink($dbPath . '-shm');
        }

        $domain->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Domain deleted successfully',
        ]);
    }

    private function sanitizeSlug(string $slug): string
    {
        $slug = strtolower($slug);
        $slug = preg_replace('/[^a-z0-9_]/', '', $slug);

        if (empty($slug) || !preg_match('/^[a-z]/', $slug)) {
            throw ValidationException::withMessages([
                'slug' => 'Slug must start with a letter and contain only lowercase alphanumeric and underscores',
            ]);
        }

        return $slug;
    }

    private function migrateDomainDatabase(Domain $domain): void
    {
        $conn = $this->resolver->buildConnection($domain);
        $connectionName = "domain_{$domain->slug}";

        config(["database.connections.{$connectionName}" => [
            'driver' => 'sqlite',
            'database' => $this->resolver->getDbPath($domain),
            'prefix' => '',
        ]]);

        // Create shared tables
        Schema::connection($connectionName)->create('program_studies', function ($table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::connection($connectionName)->create('academic_years', function ($table) {
            $table->id();
            $table->string('year');
            $table->string('semester');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        // Create domain-specific tables
        match ($domain->slug) {
            'students' => $this->createStudentsTables($connectionName),
            'dosens' => $this->createDosensTables($connectionName),
            'courses' => $this->createCoursesTables($connectionName),
            default => null,
        };
    }

    private function createStudentsTables(string $connection): void
    {
        Schema::connection($connection)->create('students', function ($table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('gender');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('program_study_id')->constrained();
            $table->foreignId('academic_year_id')->constrained();
            $table->timestamps();
        });

        Schema::connection($connection)->create('enrollments', function ($table) {
            $table->id();
            $table->foreignId('student_id')->constrained();
            $table->foreignId('course_id')->constrained();
            $table->string('grade')->nullable();
            $table->string('status')->default('enrolled');
            $table->timestamps();
        });
    }

    private function createDosensTables(string $connection): void
    {
        Schema::connection($connection)->create('dosens', function ($table) {
            $table->id();
            $table->string('dosen_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('nidn')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    private function createCoursesTables(string $connection): void
    {
        Schema::connection($connection)->create('courses', function ($table) {
            $table->id();
            $table->string('course_id')->unique();
            $table->string('name');
            $table->integer('credits');
            $table->foreignId('program_study_id')->constrained();
            $table->foreignId('dosen_id')->constrained();
            $table->timestamps();
        });
    }
}
