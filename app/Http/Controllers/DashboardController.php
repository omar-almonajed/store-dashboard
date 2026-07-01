<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Dish;
use App\Models\Reservation;
use Illuminate\View\View;
use App\Models\User;
// use App\Models\Sale;  // علقت هذا السطر لأن الموديل غير موجود

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $usersCount = User::count();

        // مؤقتاً نضع قيمة ثابتة أو صفرية للمبيعات الشهرية
        $monthlySales = 12500; // يمكنك تغييرها لاحقاً أو ربطها بالموديل Sale

        $dishesCount = Dish::count();

        $reservationsCount = Reservation::where('user_id', $userId)->count();

        $latestReservations = Reservation::with('dish')
            ->where('user_id', $userId)
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'usersCount',
            'monthlySales',
            'dishesCount',
            'reservationsCount',
            'latestReservations'
        ));
    }
}
