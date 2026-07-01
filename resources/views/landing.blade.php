<!-- resources/views/landing.blade.php -->
@extends('layouts.app')

@section('content')
<div class="page-card p-5 sm:p-6 lg:p-8">
    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex items-center rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800">الواجهة الرئيسية</span>
            <h1 class="page-title mt-4">أحدث الأطباق</h1>
            <p class="page-subtitle">واجهة عرض بسيطة ومريحة تساعد الزائر يكتشف الأطباق بسرعة قبل الدخول للتفاصيل أو الحجز.</p>
        </div>
    </div>

    <div class="dish-grid">
        @foreach($dishes as $dish)
            <article class="dish-card">
                <img
                    src="{{ $dish->image_url }}"
                    alt="{{ $dish->name }}"
                    class="dish-thumb"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('images/default-dish.png') }}';"
                >

                <div class="dish-body">
                    <h2 class="dish-name">{{ $dish->name }}</h2>
                    <p class="dish-text">{{ \Illuminate\Support\Str::limit($dish->description, 80) }}</p>
                    <div class="mt-5 flex items-center justify-between gap-3">
                        <span class="price-pill">{{ number_format($dish->price, 2) }} ل.س</span>
                        <a href="{{ route('dishes.show', $dish->id) }}" class="action-link">تفاصيل</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pagination-wrap">
        {{ $dishes->links('pagination::tailwind') }}
    </div>
</div>
@endsection
