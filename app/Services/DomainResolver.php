<?php

namespace App\Services;

use App\Exceptions\InvalidDomainException;
use App\Models\Domain;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

class DomainResolver
{
    private const DB_DIR = 'domains';
    private const ALLOWED_SLUG_PATTERN = '/^[a-z0-9_]+$/';

    /**
     * Get the database file path for a domain.
     */
    public function getDbPath(Domain $domain): string
    {
        $path = database_path(self::DB_DIR . "/{$domain->slug}.sqlite");
        $this->validatePath($path);

        return $path;
    }

    /**
     * Build a dynamic database connection for a domain.
     */
    public function buildConnection(Domain $domain): Connection
    {
        $path = $this->getDbPath($domain);

        if (!file_exists($path)) {
            throw new InvalidDomainException("Database file not found for domain: {$domain->slug}");
        }

        return DB::build([
            'driver' => 'sqlite',
            'database' => $path,
            'prefix' => '',
        ]);
    }

    /**
     * Get statistics for a domain database.
     */
    public function getStats(Domain $domain): array
    {
        try {
            $conn = $this->buildConnection($domain);

            $tables = ['students', 'dosens', 'courses', 'enrollments', 'program_studies', 'academic_years'];
            $stats = [];

            foreach ($tables as $table) {
                try {
                    $stats[$table] = $conn->table($table)->count();
                } catch (\Exception $e) {
                    $stats[$table] = 0;
                }
            }

            $filePath = $this->getDbPath($domain);
            $stats['file_size_bytes'] = file_exists($filePath) ? filesize($filePath) : 0;

            return $stats;
        } catch (InvalidDomainException $e) {
            throw $e;
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Ensure the domains directory exists.
     */
    public function ensureDomainDirectory(): void
    {
        $dir = database_path(self::DB_DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    /**
     * Validate the database path to prevent path traversal.
     */
    private function validatePath(string $path): void
    {
        $realPath = realpath(dirname($path));
        $allowedBase = realpath(database_path(self::DB_DIR));

        if (!$realPath || !$allowedBase) {
            throw new InvalidDomainException("Invalid database path configuration");
        }

        if (!str_starts_with($realPath, $allowedBase)) {
            throw new InvalidDomainException("Path traversal detected");
        }
    }

    /**
     * Validate slug format.
     */
    public function validateSlug(string $slug): bool
    {
        return (bool) preg_match(self::ALLOWED_SLUG_PATTERN, $slug);
    }
}
