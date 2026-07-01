@extends('layouts.app')

@section('content')
<div class="page-card mx-auto max-w-3xl p-5 sm:p-6 lg:p-8">
    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800">إدارة الأطباق</span>
            <h2 class="page-title mt-4 text-2xl sm:text-3xl">إضافة طبق جديد</h2>
            <p class="page-subtitle">أضف طبقًا جديدًا مع الصورة والتصنيف من خلال نموذج نظيف وواضح.</p>
        </div>
    </div>

    <!-- عرض الأخطاء -->
    @if($errors->any())
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- نموذج إضافة طبق -->
    <form action="{{ route('dishes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-100 bg-white/85 p-5 shadow-lg">
        @csrf

        <!-- اسم الطبق -->
        <div class="mb-4">
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">اسم الطبق</label>
            <input type="text" name="name" id="name"
                   class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('name') border-rose-400 @else border-slate-200 @enderror"
                   value="{{ old('name') }}" required>
            @error('name')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- وصف الطبق -->
        <div class="mb-4">
            <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">الوصف</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('description') border-rose-400 @else border-slate-200 @enderror">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- السعر -->
        <div class="mb-4">
            <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">السعر</label>
            <input type="number" name="price" id="price" step="0.01"
                   class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('price') border-rose-400 @else border-slate-200 @enderror"
                   value="{{ old('price') }}" required>
            @error('price')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- التصنيف -->
        <div class="mb-4">
                <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">التصنيف</label>
            <select name="category_id" id="category_id"
                    class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('category_id') border-rose-400 @else border-slate-200 @enderror" required>
                <option value="">-- اختر تصنيفاً --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- الصورة -->
        <div class="mb-4">
            <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">صورة الطبق</label>
            <input type="file" name="image" id="image"
                   class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition file:mr-4 file:rounded-lg file:border-0 file:bg-teal-100 file:px-4 file:py-2 file:font-semibold file:text-teal-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('image') border-rose-400 @else border-slate-200 @enderror"
                   accept="image/*">
            @error('image')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- زر الإرسال -->
        <button type="submit" class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white shadow-lg transition hover:bg-teal-800">
            إضافة الطبق
        </button>
    </form>
</div>
@endsection
