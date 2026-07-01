@extends('layouts.app')

@section('content')
<div class="page-card p-5 sm:p-6 lg:p-8">

    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex items-center rounded-full bg-slate-200 px-3 py-1 text-xs font-bold text-slate-700">نتائج البحث</span>
            <h1 class="page-title mt-4 text-2xl sm:text-3xl">"{{ $query }}"</h1>
            <p class="page-subtitle">عرض منظم للأطباق المطابقة مع تنقل واضح بين الصفحات.</p>
        </div>
    </div>

    @if($dishes->count() > 0)
        <div class="dish-grid">
            @foreach($dishes as $dish)
                <article class="dish-card">
                    @if($dish->image_path && file_exists(storage_path('app/public/' . $dish->image_path)))
                        <img src="{{ asset('storage/' . $dish->image_path) }}" alt="{{ $dish->name }}" class="dish-thumb">
                    @endif
                    <div class="dish-body">
                        <h2 class="dish-name">{{ $dish->name }}</h2>
                        <p class="dish-text">{{ Str::limit($dish->description, 50) }}</p>
                        <p class="mt-4"><span class="price-pill">{{ number_format($dish->price, 2) }} ل.س</span></p>
                        <a href="{{ route('dishes.show', $dish->id) }}" class="action-link mt-4 inline-block">
                            عرض التفاصيل
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $dishes->links('pagination::tailwind') }}
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white/80 p-6 text-center text-slate-600">
            لا توجد أطباق مطابقة لبحثك.
        </div>
    @endif

</div>
@endsection
