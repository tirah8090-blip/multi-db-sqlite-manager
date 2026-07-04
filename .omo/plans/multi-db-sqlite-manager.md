# Multi-DB SQLite Database Manager - Work Plan

## Architecture Decision

**Multi-DB is correct** (4/5 consensus). Each domain gets isolated SQLite file.

- Dynamic Connection: `DB::build()` (NOT `DB::extend()`)
- Domain registry in main DB (`domains` table)
- Domain-specific migration directories
- Service-layer analytics (no SQL-level cross-DB JOINs)
- 5-layer security: path traversal, filename whitelist, ATTACH prevention, rate limiting, SQLITE_BUSY

## Security: 5-Layer Defense

1. **Path Traversal Prevention** — `realpath()` validation
2. **Filename Whitelist** — lowercase alphanumeric + underscore only
3. **ATTACH Prevention** — Block via QueryExecuted listener
4. **Rate Limiting** — Per-IP, per-admin, per-domain
5. **SQLITE_BUSY Handling** — busy_timeout 5000ms + WAL mode

---

## TODOs

### Wave 1: Foundation (parallel)

1. [x] Domain model + migration — Create `domains` table migration + `Domain` Eloquent model
2. [x] Domain-specific migration schemas — Create schema definition files in `database/migrations/domains/`

### Wave 2: Core Services

3. [x] DomainResolver service — Create `app/Services/DomainResolver.php` with DB::build() + path validation
4. [x] MigrateDomain artisan command — Create `app/Console/Commands/MigrateDomainCommand.php`

### Wave 3: API Layer

5. [x] DomainController + API routes — CRUD for domain management
6. [x] AnalyticsService — Cross-domain analytics aggregation

### Wave 4: Tests + Security

7. [x] Domain CRUD API tests — `tests/Feature/Api/V1/DomainTest.php`
8. [x] Analytics endpoint + tests — `tests/Feature/Api/V1/AnalyticsTest.php`
9. [x] Security hardening — ATTACH prevention + rate limiting
10. [x] Update existing controllers for domain context — Add optional `?domain=` parameter

### Wave 5: Final Verification

11. [x] Run full test suite — Verify all tests pass

---

## Final Verification Wave

F1. [x] All tests pass (61 tests, 181 assertions)
F2. [x] Domain CRUD works
F3. [x] Analytics endpoint returns correct data
F4. [x] Security measures active
