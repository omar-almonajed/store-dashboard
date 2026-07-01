<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // يمكنك تسجيل خدمات إضافية هنا إذا لزم الأمر
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // تعيين الطول الافتراضي لأعمدة النصوص لتجنب مشاكل مع قواعد بيانات MySQL القديمة
    Paginator::useBootstrap(); // أو Paginator::useBootstrapFive();
    }
}
