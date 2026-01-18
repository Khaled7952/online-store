<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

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
        Paginator::useBootstrapFive();
        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");

        $robotsPath = public_path('robots.txt');
if (File::exists($robotsPath)) {
    $content = File::get($robotsPath);
    if (str_contains($content, '{{APP_URL}}')) {
        $updated = str_replace('{{APP_URL}}', rtrim(config('app.url'), '/'), $content);
        File::put($robotsPath, $updated);
    }
}

    }
}
