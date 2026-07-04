<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('domain-create', function (Request $request) {
            return Limit::perDay(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('domain-delete', function (Request $request) {
            return Limit::perDay(5)->by($request->user()?->id ?: $request->ip());
        });

        // ATTACH Prevention — block ATTACH DATABASE queries for security
        DB::listen(function ($query) {
            if (stripos($query->sql, 'ATTACH') !== false) {
                throw new \RuntimeException('ATTACH DATABASE is disabled for security reasons');
            }
        });

        Event::listen(ConnectionEstablished::class, function (ConnectionEstablished $event) {
            if ($event->connectionName === 'sqlite') {
                $event->connection->getPdo()->exec('PRAGMA cache_size=-64000');
                $event->connection->getPdo()->exec('PRAGMA mmap_size=268435456');
                $event->connection->getPdo()->exec('PRAGMA temp_store=MEMORY');
            }
        });
    }
}
