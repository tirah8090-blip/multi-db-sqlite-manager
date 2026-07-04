<?php

namespace App\Console\Commands;

use App\Models\Domain;
use App\Services\DomainResolver;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MigrateDomainCommand extends Command
{
    protected $signature = 'migrate:domain 
                            {slug? : Domain slug to migrate}
                            {--all : Migrate all active domains}
                            {--fresh : Drop all tables and re-migrate}
                            {--force : Force in production}';

    protected $description = 'Run migrations for a specific domain database';

    public function handle(DomainResolver $resolver): int
    {
        if ($this->option('all')) {
            $domains = Domain::where('status', 'active')->get();

            if ($domains->isEmpty()) {
                $this->error('No active domains found.');
                return self::FAILURE;
            }

            foreach ($domains as $domain) {
                $this->migrateDomain($domain, $resolver);
            }

            return self::SUCCESS;
        }

        $slug = $this->argument('slug');

        if (!$slug) {
            $this->error('Please provide a domain slug or use --all flag.');
            return self::FAILURE;
        }

        $domain = Domain::where('slug', $slug)->first();

        if (!$domain) {
            $this->error("Domain not found: {$slug}");
            return self::FAILURE;
        }

        $this->migrateDomain($domain, $resolver);

        return self::SUCCESS;
    }

    private function migrateDomain(Domain $domain, DomainResolver $resolver): void
    {
        $this->info("Migrating domain: {$domain->slug}");

        $resolver->ensureDomainDirectory();

        $dbPath = $resolver->getDbPath($domain);
        if (!file_exists($dbPath)) {
            touch($dbPath);
        }

        $connectionName = "domain_{$domain->slug}";

        // Register the connection dynamically
        config(["database.connections.{$connectionName}" => [
            'driver' => 'sqlite',
            'database' => $resolver->getDbPath($domain),
            'prefix' => '',
        ]]);

        if ($this->option('fresh')) {
            $this->info("Dropping all tables for {$domain->slug}...");
            $this->dropAllTables($connectionName);
        }

        // Create shared tables
        $this->createSharedTables($connectionName);

        // Create domain-specific tables based on slug
        $this->createDomainTables($domain->slug, $connectionName);

        $this->info("Successfully migrated domain: {$domain->slug}");
    }

    private function createSharedTables(string $connection): void
    {
        Schema::connection($connection)->create('program_studies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::connection($connection)->create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('year');
            $table->string('semester');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        $this->info("  Created shared tables: program_studies, academic_years");
    }

    private function createDomainTables(string $slug, string $connection): void
    {
        match ($slug) {
            'students' => $this->createStudentsTables($connection),
            'dosens' => $this->createDosensTables($connection),
            'courses' => $this->createCoursesTables($connection),
            default => $this->info("  No specific tables for domain type: {$slug}"),
        };
    }

    private function createStudentsTables(string $connection): void
    {
        Schema::connection($connection)->create('students', function (Blueprint $table) {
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

        Schema::connection($connection)->create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained();
            $table->foreignId('course_id')->constrained();
            $table->string('grade')->nullable();
            $table->string('status')->default('enrolled');
            $table->timestamps();
        });

        $this->info("  Created tables: students, enrollments");
    }

    private function createDosensTables(string $connection): void
    {
        Schema::connection($connection)->create('dosens', function (Blueprint $table) {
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

        $this->info("  Created tables: dosens");
    }

    private function createCoursesTables(string $connection): void
    {
        Schema::connection($connection)->create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_id')->unique();
            $table->string('name');
            $table->integer('credits');
            $table->foreignId('program_study_id')->constrained();
            $table->foreignId('dosen_id')->constrained();
            $table->timestamps();
        });

        $this->info("  Created tables: courses");
    }

    private function dropAllTables(string $connection): void
    {
        $tables = ['enrollments', 'students', 'courses', 'dosens', 'academic_years', 'program_studies'];

        foreach ($tables as $table) {
            if (Schema::connection($connection)->hasTable($table)) {
                Schema::connection($connection)->dropIfExists($table);
                $this->info("  Dropped table: {$table}");
            }
        }
    }
}
