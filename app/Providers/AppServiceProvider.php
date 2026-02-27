<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Bar;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Request;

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
        // Share active bar context to all views if accessed via subdomain
        $host = Request::getHost();
        

        if (!app()->runningInConsole() && str_contains($host, env('APP_DOMAIN'))) {
            $parts = explode('.', $host);
            $subdomain = $parts[0] ?? null;
            

            if ($subdomain && $subdomain !== '127') {
                $bar = Bar::where('subdomain', $subdomain)->first();
                View::share('activeBar', $bar);
            }
        }
    }
}
