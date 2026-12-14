<?php

namespace App\Providers;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Services\DrivingLessonSchedulerService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LessonSchedulerInterface::class, DrivingLessonSchedulerService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
