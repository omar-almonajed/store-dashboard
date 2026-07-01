@extends('layouts.app')

@section('content')
<div class="page-card mx-auto max-w-5xl p-5 sm:p-6 lg:p-8">
    <div class="grid gap-8 lg:grid-cols-[320px,1fr] lg:items-start">

    <div class="overflow-hidden rounded-3xl shadow-xl">
        @if($dish->image_path && file_exists(storage_path('app/public/' . $dish->image_path)))
            <img 
                src="{{ asset('storage/' . $dish->image_path) }}"
                alt="{{ $dish->name }}"
                class="h-80 w-full object-cover object-center"
                loading="lazy"
            >
        @else
            <img 
                src="https://via.placeholder.com/144?text=No+Image"
                alt="لا توجد صورة"
                class="h-80 w-full object-cover object-center"
                loading="lazy"
            >
        @endif
    </div>

    <div>

        <div class="page-hero mb-6">
            <div class="relative z-10">
                <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800">تفاصيل الطبق</span>
                <h1 class="page-title mt-4 text-3xl">{{ $dish->name }}</h1>
            </div>
        </div>

        {{-- رسالة نجاح --}}
        @if(session('success'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- عرض الأخطاء --}}
        @if($errors->any())
            <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- معلومات الطبق --}}
        <div class="grid gap-4 rounded-2xl border border-slate-100 bg-white/90 p-5 shadow-lg">
            <p class="text-slate-700 leading-7"><span class="font-bold text-slate-900">الوصف:</span> {{ $dish->description ?? 'لا يوجد وصف' }}</p>
            <p class="text-slate-700"><span class="font-bold text-slate-900">السعر:</span> {{ number_format($dish->price, 2) }} ل.س</p>
            <p class="text-slate-700"><span class="font-bold text-slate-900">التصنيف:</span> {{ $dish->category ? $dish->category->name : 'غير محدد' }}</p>
        </div>

        {{-- نموذج الحجز --}}
        <form action="{{ route('dishes.reserve', $dish->id) }}" method="POST" class="mt-6 flex flex-wrap items-center gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-lg">
            @csrf
            <input type="number" name="quantity"
                   class="w-28 rounded-xl border border-slate-200 px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100"
                   placeholder="العدد" min="1" required>

            <button type="submit"
                    class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white shadow-lg transition hover:bg-teal-800">
                حجز الطبق
            </button>
        </form>

        {{-- زر الرجوع --}}
        <div class="mt-6">
            <a href="{{ route('dishes.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900 hover:underline">
                ← الرجوع إلى قائمة الأطباق
            </a>
        </div>

    </div>

</div>
@endsection
