# SQLite Backup Strategy

## Production Backup Command

```bash
sqlite3 database/database.sqlite ".backup backup/database-$(date +%Y%m%d-%H%M%S).sqlite"
```

## Why NOT `cp`

Raw `cp` or file copy loses WAL data. Always use `.backup`.

## Automated Backup (cron)

```bash
0 2 * * * sqlite3 /path/to/database.sqlite ".backup /path/to/backup/db-$(date +\%Y\%m\%d).sqlite"
```

## Restore

```bash
sqlite3 database/database.sqlite ".restore backup/database-20260704.sqlite"
```

## Verify Backup Integrity

```bash
sqlite3 backup/database.sqlite "PRAGMA integrity_check;"
```

## Notes

- SQLite WAL mode requires `sqlite3 .backup` for consistent backups
- Never copy a live database file directly
- Test restore process regularly
- Keep at least 7 days of backups
