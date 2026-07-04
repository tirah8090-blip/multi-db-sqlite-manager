# Laravel 12 SQLite API Manager - Production Plan

## Architecture Decision

**Single SQLite DB** (unanimous 5/5 analysts). Multi-DB is dead.

- SQLite FK constraints only work within single file
- Eloquent relationships don't work across SQLite files
- Academic system needs cross-entity JOINs
- Domain-grouped tables: `students`, `dosens`, `courses` (NOT prefixed)

## Production SQLite Config

```php
'sqlite' => [
    'driver' => 'sqlite',
    'database' => env('DB_DATABASE', database_path('database.sqlite')),
    'foreign_key_constraints' => true,
    'journal_mode' => 'WAL',
    'busy_timeout' => 5000,
    'synchronous' => 'NORMAL',
    'pragmas' => [
        'cache_size' => '-64000',
        'mmap_size' => '268435456',
        'temp_store' => 'MEMORY',
    ],
],
```

## SQLite "Like MySQL" Equivalents

| MySQL | SQLite |
|---|---|
| ENUM | CHECK constraint (better) |
| AUTO_INCREMENT | INTEGER PRIMARY KEY AUTOINCREMENT |
| FOREIGN KEY | PRAGMA foreign_keys=ON |
| ALTER TABLE | Limited (ADD COLUMN only) |
| JSON | JSON1 (more powerful) |
| FULLTEXT | FTS5 (better) |

## Scale Thresholds

| Metric | Value |
|---|---|
| Sweet spot | 1K-5K RPS read-heavy |
| Write ceiling | 500-1000 writes/sec |
| Database size | <50GB |
| Exit trigger | Sustained write throughput >1K/sec |

## Deployment Constraints

- No blue-green deploys (SQLite = single-writer)
- Backup: `sqlite3 database.sqlite ".backup backup.sqlite"` — NOT raw `cp`
- Rolling deploys only
- Single-server — LiteFS overkill for academic system

---

## Database Schema

```
program_studies (id, code, name, timestamps)
academic_years (id, year, semester, is_active, timestamps)
students (id, student_id, first_name, last_name, email, gender, phone, address, program_study_id FK, academic_year_id FK, timestamps)
dosens (id, dosen_id, first_name, last_name, email, nidn, phone, address, timestamps)
courses (id, course_id, name, credits, program_study_id FK, dosen_id FK, timestamps)
enrollments (id, student_id FK, course_id FK, grade, status, timestamps)
```

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | /api/v1/students | List students (paginated) |
| POST | /api/v1/students | Create student |
| GET | /api/v1/students/{id} | Show student |
| PUT | /api/v1/students/{id} | Update student |
| DELETE | /api/v1/students/{id} | Delete student |
| GET | /api/v1/dosens | List dosens |
| POST | /api/v1/dosens | Create dosen |
| GET | /api/v1/dosens/{id} | Show dosen |
| PUT | /api/v1/dosens/{id} | Update dosen |
| DELETE | /api/v1/dosens/{id} | Delete dosen |
| GET | /api/v1/courses | List courses |
| POST | /api/v1/courses | Create course |
| GET | /api/v1/courses/{id} | Show course |
| PUT | /api/v1/courses/{id} | Update course |
| DELETE | /api/v1/courses/{id} | Delete course |
| GET | /api/v1/enrollments | List enrollments |
| POST | /api/v1/enrollments | Create enrollment |
| GET | /api/v1/enrollments/{id} | Show enrollment |
| PUT | /api/v1/enrollments/{id} | Update enrollment |
| DELETE | /api/v1/enrollments/{id} | Delete enrollment |
| GET | /api/v1/program-studies | List program studies |
| POST | /api/v1/program-studies | Create program study |
| GET | /api/v1/program-studies/{id} | Show program study |
| PUT | /api/v1/program-studies/{id} | Update program study |
| DELETE | /api/v1/program-studies/{id} | Delete program study |
| GET | /api/v1/academic-years | List academic years |
| POST | /api/v1/academic-years | Create academic year |
| GET | /api/v1/academic-years/{id} | Show academic year |
| PUT | /api/v1/academic-years/{id} | Update academic year |
| DELETE | /api/v1/academic-years/{id} | Delete academic year |
| POST | /api/v1/auth/login | Login (Sanctum token) |
| POST | /api/v1/auth/logout | Revoke token |

---

## TODOs

### Wave 1: Project Setup

1. [x] Install Laravel 12 — Run `composer create-project laravel/laravel .` in `/home/user/app/laravelproject`, verify `php artisan --version`
2. [x] Configure SQLite database — Edit `.env` (DB_CONNECTION=sqlite), create empty `database/database.sqlite`, edit `config/database.php` with WAL + PRAGMAs, verify `php artisan migrate`
3. [x] Install Sanctum — Run `php artisan install:api`, verify auth routes exist

### Wave 2: Database Migrations

4. [x] Create program_studies migration — Columns: id, code (unique), name, timestamps
5. [x] Create academic_years migration — Columns: id, year, semester, is_active, timestamps
6. [x] Create students migration — Columns: id, student_id (unique), first_name, last_name, email (unique), gender (CHECK), phone, address, program_study_id FK, academic_year_id FK, timestamps
7. [x] Create dosens migration — Columns: id, dosen_id (unique), first_name, last_name, email (unique), nidn (unique), phone, address, timestamps
8. [x] Create courses migration — Columns: id, course_id (unique), name, credits, program_study_id FK, dosen_id FK, timestamps
9. [x] Create enrollments migration — Columns: id, student_id FK, course_id FK, grade, status (CHECK), timestamps

### Wave 3: Models + Relationships

10. [x] Create Eloquent models — ProgramStudy, AcademicYear, Student, Dosen, Course, Enrollment with proper relationships

### Wave 4: API Layer

11. [x] Create FormRequest validation classes — 12 request classes for store/update operations
12. [x] Create API Resource classes — 6 resource classes for data transformation

### Wave 5: Controllers

13. [x] Create CRUD controllers — 6 controllers with index/store/show/update/destroy

### Wave 6: Routes + Auth

14. [x] Define API routes — `/api/v1/` group with auth:sanctum, CRUD routes for all entities
15. [x] Add rate limiting — Configure rate limiter in AppServiceProvider

### Wave 7: Tests

16. [x] Create feature tests — 7 test files covering CRUD + validation + 404

### Wave 8: Final Verification

17. [x] Final verification — All tests pass, all routes listed, SQLite PRAGMAs working
18. [x] Backup documentation — Create BACKUP.md with backup/restore commands

---

## Final Verification Wave

F1. [x] All tests pass
F2. [x] All routes listed
F3. [x] SQLite PRAGMAs configured
F4. [x] Backup documentation complete
