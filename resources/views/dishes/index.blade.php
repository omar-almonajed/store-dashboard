@extends('layouts.app')

@section('content')
<div class="page-card p-5 sm:p-6 lg:p-8">
    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">قائمة الأطباق</span>
            <h1 class="page-title mt-4">🍽 استعرض الأطباق المتاحة</h1>
            <p class="page-subtitle">اختر تصنيفًا بسرعة، ثم تصفح الأطباق بواجهة مرتبة وواضحة على كل الأجهزة.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('dishes.index') }}" class="filter-bar">
        <div>
            <label for="category" class="filter-label block mb-1">التصنيف</label>
            <p class="text-sm text-slate-500">فلتر يعرض لك الأطباق حسب القسم مباشرة.</p>
        </div>
        <select name="category" id="category" onchange="this.form.submit()" class="filter-select">
            <option value="">كل التصنيفات</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="dish-grid">
        @foreach ($dishes as $dish)
            @php
                $imagePath = $dish->image_path && file_exists(public_path('storage/' . $dish->image_path))
                    ? asset('storage/' . $dish->image_path)
                    : 'https://via.placeholder.com/400x300?text=No+Image';
            @endphp

            <article class="dish-card">
                <img
                    src="{{ $imagePath }}" 
                    alt="{{ $dish->name }}" 
                    class="dish-thumb" 
                    loading="lazy"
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
