@extends('layouts.app')

@section('content')
<div class="page-card mx-auto max-w-md p-6 sm:p-8">
    <div class="page-hero mb-6 text-center">
        <div class="relative z-10">
            <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">انضم الآن</span>
            <h2 class="page-title mt-4 text-2xl sm:text-3xl">إنشاء حساب جديد</h2>
            <p class="page-subtitle mx-auto">سجّل دخولك لبدء الحجز وحفظ تفضيلاتك داخل الموقع.</p>
        </div>
    </div>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            {{-- الاسم --}}
            <div class="mb-5">
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">الاسم</label>
                <input 
                    id="name" 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autocomplete="name" 
                    autofocus
                    placeholder="أدخل اسمك الكامل"
                    class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:ring-4 focus:ring-teal-100 @error('name') border-rose-400 focus:border-rose-500 @else border-slate-200 focus:border-teal-500 @enderror"
                >
                @error('name')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- البريد الإلكتروني --}}
            <div class="mb-5">
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">البريد الإلكتروني</label>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autocomplete="email" 
                    placeholder="example@mail.com"
                    class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:ring-4 focus:ring-teal-100 @error('email') border-rose-400 focus:border-rose-500 @else border-slate-200 focus:border-teal-500 @enderror"
                >
                @error('email')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- كلمة المرور --}}
            <div class="mb-5">
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">كلمة المرور</label>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="new-password" 
                    placeholder="أدخل كلمة المرور"
                    class="w-full rounded-xl border px-4 py-3 shadow-sm outline-none transition focus:ring-4 focus:ring-teal-100 @error('password') border-rose-400 focus:border-rose-500 @else border-slate-200 focus:border-teal-500 @enderror"
                >
                @error('password')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- تأكيد كلمة المرور --}}
            <div class="mb-6">
                <label for="password-confirm" class="mb-2 block text-sm font-semibold text-slate-700">تأكيد كلمة المرور</label>
                <input 
                    id="password-confirm" 
                    type="password" 
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password" 
                    placeholder="أعد كتابة كلمة المرور"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100"
                >
            </div>

            {{-- زر التسجيل --}}
            <button 
                type="submit" 
                class="w-full rounded-xl bg-teal-700 py-3 font-bold text-white shadow-lg transition duration-300 hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
            >
                تسجيل
            </button>
        </form>
</div>
@endsection
