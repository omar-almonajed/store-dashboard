<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dish;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\StoreReservationRequest;

class DishController extends Controller
{
    // عرض قائمة الأطباق مع الفلترة
    public function index(Request $request)
    {
        
        $categories = Category::all();

        $query = Dish::query();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $dishes = $query->paginate(12)->withQueryString();

        return view('dishes.index', compact('dishes', 'categories'));
    }

    // عرض تفاصيل طبق معيّن باستخدام Route Model Binding
    public function show(Dish $dish)
    {
        $dish->load('category');
        return view('dishes.show', compact('dish'));
    }

    // حفظ طبق جديد
    public function store(StoreDishRequest $request)
    {
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('dishes', 'public')
            : null;

        Dish::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'category_id' => $request->category_id,
            'image_path'  => $imagePath,
        ]);

        return redirect()->route('dishes.index')->with('success', 'تمت إضافة الطبق بنجاح ✅');
    }

    // حجز طبق
    public function reserve(StoreReservationRequest $request, $dishId)
    {
        Reservation::create([
            'user_id' => Auth::id(),
            'dish_id' => $dishId,
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'تم حجز الطبق بنجاح ✅');
    }

    // صفحة البحث
    public function search(Request $request)
    {
        $query = $request->input('query');

        $dishes = Dish::where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->paginate(12)
                  ->withQueryString();

        return view('dishes.search', compact('dishes', 'query'));
    }

    // الصفحة الرئيسية التفاعلية (landing page)
    public function landing()
   {
    $dishes = Dish::with('category')->latest('created_at')->paginate(8)->withQueryString(); // أو ->take(8)->get() لو تريد مجموعة ثابتة
    return view('landing', compact('dishes'));
   }
}
