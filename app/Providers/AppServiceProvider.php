<?php

namespace App\Providers;

use App\Database\Turso\TursoConnection;
use App\Database\Turso\TursoPdo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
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
        if (env('VERCEL') || env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        $resolver = function ($connection, $database, $prefix, $config) {
            $url = $config['url'] ?? $database;
            $token = $config['auth_token'] ?? '';
            $pdo = new TursoPdo($url, $token);

            return new TursoConnection($pdo, $database, $prefix, $config);
        };

        DB::extend('libsql', fn ($config, $name) => $resolver(null, $config['database'] ?? 'libsql', $config['prefix'] ?? '', $config));
        DB::extend('turso', fn ($config, $name) => $resolver(null, $config['database'] ?? 'libsql', $config['prefix'] ?? '', $config));
    }
}
