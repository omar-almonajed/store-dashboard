<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreReservationFormRequest;
use App\Http\Requests\UpdateReservationRequest;

class ReservationController extends Controller
{
    /**
     * تخزين حجز جديد أو تحديث حجز موجود لنفس الطبق.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreReservationFormRequest $request)
    {
        $userId = Auth::id();

        $existing = Reservation::where('user_id', $userId)
            ->where('dish_id', $request->dish_id)
            ->first();

        if ($existing) {
            $existing->quantity += $request->quantity;
            $existing->save();
        } else {
            Reservation::create([
                'user_id'  => $userId,
                'dish_id'  => $request->dish_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'تم حجز الطبق بنجاح ✅');
    }

    /**
     * عرض قائمة جميع الحجوزات الخاصة بالمستخدم.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $reservations = Reservation::with('dish')
            ->where('user_id', Auth::id())
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    /**
     * عرض صفحة تعديل حجز معين.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        return view('reservations.edit', compact('reservation'));
    }

    /**
     * تحديث كمية الحجز.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $reservation->quantity = $request->quantity;
        $reservation->save();

        return redirect()->route('reservations.index')->with('success', 'تم تحديث الحجز بنجاح ✅');
    }

    /**
     * حذف حجز معين.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Reservation $reservation)
    {
        $this->authorize('delete', $reservation);

        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'تم حذف الحجز بنجاح ✅');
    }
}
