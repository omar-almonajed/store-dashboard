@extends('layouts.app')

@section('content')
<div class="page-card p-5 sm:p-6 lg:p-8" dir="rtl">
    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800">الحجوزات</span>
            <h2 class="page-title mt-4 text-2xl sm:text-3xl">حجوزاتي</h2>
            <p class="page-subtitle">كل الحجوزات الخاصة بك في مكان واحد، مع تعديل وحذف سريع.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($reservations->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white/80 p-6 text-slate-600">
            لم تقم بحجز أي طبق حتى الآن.
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-lg">
            <table class="min-w-full divide-y divide-slate-200 text-right" dir="rtl">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-slate-600">اسم الطبق</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-slate-600">العدد</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-slate-600">تاريخ الحجز</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-slate-600">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($reservations as $reservation)
                        <tr class="transition hover:bg-emerald-50/60">
                            <td class="px-6 py-4 text-sm font-medium text-slate-800">{{ $reservation->dish->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $reservation->quantity }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $reservation->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">
                                <div class="flex flex-row-reverse justify-start gap-2">
                                <a href="{{ route('reservations.edit', $reservation) }}" class="rounded-xl bg-amber-400 px-3 py-2 text-xs font-bold text-slate-950 transition hover:bg-amber-300">تعديل</a>

                                <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف الحجز؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl bg-rose-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-rose-600">حذف</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
