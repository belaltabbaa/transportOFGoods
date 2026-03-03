<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();

        // Brute-force protection for API login endpoint.
        RateLimiter::for('login', function (Request $request) {
            $username = mb_strtolower((string) $request->input('username', ''), 'UTF-8');
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(5)->by($username . '|' . $ip),
                Limit::perMinute(20)->by($ip),
            ];
        });
    }
}
