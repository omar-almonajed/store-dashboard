@extends('layouts.app')

@section('content')
<div class="page-card p-5 sm:p-6 lg:p-8">
        <div class="page-hero mb-8">
                <div class="relative z-10">
                        <span class="inline-flex rounded-full bg-slate-200 px-3 py-1 text-xs font-bold text-slate-700">لوحة التحكم</span>
                        <h1 class="page-title mt-4">لوحة التحكم</h1>
                        <p class="page-subtitle">ملخص سريع للنشاط والإحصاءات مع واجهة أوضح وأفخم.</p>
                </div>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4 mb-10">

        {{-- بطاقة عدد المستخدمين --}}
        <div class="rounded-3xl bg-gradient-to-r from-sky-600 to-cyan-600 p-6 text-white shadow-xl transition duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-white/85">عدد المستخدمين</p>
                    <p class="mt-2 text-4xl font-black text-white">{{ $usersCount }}</p>
                </div>
                <div class="rounded-2xl bg-white/15 p-3 backdrop-blur">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A3.001 3.001 0 0112 14a3.001 3.001 0 016.879 3.804M12 14v7m0-7a4.978 4.978 0 00-4 2m8 5a4.978 4.978 0 01-4-2m0 0v-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- بطاقة المبيعات الشهرية --}}
        <div class="rounded-3xl bg-gradient-to-r from-emerald-600 to-green-500 p-6 text-white shadow-xl transition duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-white/85">المبيعات الشهرية</p>
                    <p class="mt-2 text-4xl font-black text-white">${{ number_format($monthlySales) }}</p>
                </div>
                <div class="rounded-2xl bg-white/15 p-3 backdrop-blur">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v4m0 8v4" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- بطاقة التقارير الجديدة --}}
        {{-- <div class="bg-gradient-to-r from-red-700 to-red-500 rounded-lg shadow-lg p-6 transform hover:scale-105 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-semibold text-white-solid">التقارير الجديدة</p>
                    <p class="text-4xl font-bold mt-2 text-white-solid">{{ $newReports }}</p>
                </div>
                <div class="bg-red-800 rounded-full p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4v2" />
                    </svg>
                </div>
            </div>
        </div> --}}

        {{-- بطاقة عدد الأطباق --}}
        <div class="rounded-3xl bg-gradient-to-r from-amber-500 to-orange-400 p-6 text-white shadow-xl transition duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-white/85">عدد الأطباق</p>
                    <p class="mt-2 text-4xl font-black text-white">{{ $dishesCount }}</p>
                </div>
                <div class="rounded-2xl bg-white/15 p-3 backdrop-blur">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3 7h7l-5.5 4 2 7-6-4-6 4 2-7L2 9h7l3-7z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- بطاقة الحجوزات --}}
        <div class="rounded-3xl bg-gradient-to-r from-violet-600 to-fuchsia-500 p-6 text-white shadow-xl transition duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-white/85">حجوزاتك</p>
                    <p class="mt-2 text-4xl font-black text-white">{{ $reservationsCount }}</p>
                </div>
                <div class="rounded-2xl bg-white/15 p-3 backdrop-blur">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h8m-8 4h6" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- جدول آخر الحجوزات --}}
    <section>
        <h2 class="mb-6 text-2xl font-black text-slate-800 sm:text-3xl">آخر الحجوزات</h2>
        @if($latestReservations->count())
                <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-white shadow-lg">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                        <tr>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">الطبق</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">تاريخ الحجز</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">الكمية</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">الحالة</th>
                        </tr>
                    </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($latestReservations as $reservation)
                                <tr class="cursor-pointer transition hover:bg-emerald-50/70">
                                    <td class="px-6 py-4 whitespace-nowrap text-right font-semibold text-slate-800">
                                    {{ $reservation->dish->name ?? 'غير معروف' }}
                                </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-slate-600">
                                    {{ $reservation->created_at->format('Y-m-d') }}
                                </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-slate-600">
                                    {{ $reservation->quantity }}
                                </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="inline-block rounded-full px-3 py-1 text-xs font-bold
                                        @if($reservation->status == 'pending') bg-amber-100 text-amber-800
                                        @elseif($reservation->status == 'confirmed') bg-emerald-100 text-emerald-800
                                        @elseif($reservation->status == 'cancelled') bg-rose-100 text-rose-800
                                        @else bg-slate-100 text-slate-700 @endif
                                        ">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-slate-600">لا توجد حجوزات حالياً.</p>
        @endif
    </section>
</div>
@endsection
