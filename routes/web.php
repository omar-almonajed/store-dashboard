<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية (واجهة الزائر)
|--------------------------------------------------------------------------
*/
Route::get('/', [DishController::class, 'landing'])->name('landing');

/*
|--------------------------------------------------------------------------
| الأطباق (عرض بدون تسجيل دخول)
|--------------------------------------------------------------------------
*/
Route::get('/dishes/search', [DishController::class, 'search'])->name('dishes.search');

/*
|--------------------------------------------------------------------------
| حجز طبق (يتطلب تسجيل دخول)
|--------------------------------------------------------------------------
*/
Route::post('/dishes/{dish}/reserve', [DishController::class, 'reserve'])->middleware('auth')->name('dishes.reserve');

/*
|--------------------------------------------------------------------------
| المسارات المحمية (بعد تسجيل الدخول)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // لوحة التحكم
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // تعديل الملف الشخصي
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); // تحديث بيانات الملف
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // حذف الحساب
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // إدارة الحجوزات
    Route::resource('reservations', ReservationController::class);
});

Route::resource('dishes', DishController::class);

require __DIR__.'/auth.php';
