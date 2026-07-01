@extends('layouts.app')

@section('content')
<div class="page-card mx-auto max-w-2xl p-5 sm:p-6 lg:p-8" dir="rtl">
    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">تعديل الحجز</span>
            <h2 class="page-title mt-4 text-2xl sm:text-3xl">تعديل الحجز</h2>
            <p class="page-subtitle">غيّر الكمية فقط مع بقاء الطبق نفسه واضحًا أمامك.</p>
        </div>
    </div>

    <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="space-y-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-lg" novalidate>
        @csrf
        @method('PUT')

        <div class="space-y-2">
            <label for="dish_name" class="block text-sm font-semibold text-slate-700">اسم الطبق</label>
            <input 
                type="text" 
                id="dish_name" 
                value="{{ $reservation->dish->name }}" 
                disabled
                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700" 
                aria-disabled="true"
                aria-label="اسم الطبق"
            />
        </div>

        <div class="space-y-2">
            <label for="quantity" class="block text-sm font-semibold text-slate-700">العدد</label>
            <input 
                type="number" 
                name="quantity" 
                id="quantity" 
                min="1" 
                required
                value="{{ old('quantity', $reservation->quantity) }}"
                class="w-full rounded-xl border border-slate-200 px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100"
                aria-describedby="quantity-error"
            />
            @error('quantity')
                <p id="quantity-error" class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-row-reverse items-center space-x-reverse space-x-4">
            <button type="submit"
                    class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white shadow-lg transition hover:bg-teal-800">
                تحديث
            </button>

            <a href="{{ route('reservations.index') }}"
               class="rounded-xl bg-slate-200 px-5 py-3 font-bold text-slate-700 transition hover:bg-slate-300">
                إلغاء
            </a>
        </div>
    </form>
</div>
@endsection
