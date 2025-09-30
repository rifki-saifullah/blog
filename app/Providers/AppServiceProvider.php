<?php

namespace App\Providers;

use App\Contracts\Services\CategoryServiceContract;
use App\Contracts\Services\PostServiceContract;
use App\Services\CategoryService;
use App\Services\PostService;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PostServiceContract::class, PostService::class);
        $this->app->bind(CategoryServiceContract::class, CategoryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
