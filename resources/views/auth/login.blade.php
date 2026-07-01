@extends('layouts.app')

@section('content')
<div class="page-card mx-auto max-w-md p-6 sm:p-8">
    <div class="page-hero mb-6 text-center">
        <div class="relative z-10">
            <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800">مرحبًا بعودتك</span>
            <h2 class="page-title mt-4 text-2xl sm:text-3xl">تسجيل الدخول</h2>
            <p class="page-subtitle mx-auto">ادخل إلى حسابك لإدارة الحجوزات ومتابعة الأطباق بسهولة.</p>
        </div>
    </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-5">
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-100 @enderror" />
                @error('email')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">كلمة المرور</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100 @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-100 @enderror" />
                @error('password')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 flex items-center gap-3">
                <input id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" class="block text-sm font-semibold text-slate-700">
                    تذكرني
                </label>
            </div>

            <div class="flex flex-col space-y-4">
                <button type="submit" class="w-full rounded-xl bg-teal-700 py-3 font-bold text-white shadow-lg transition duration-300 hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200">
                    تسجيل الدخول
                </button>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-center text-sm font-semibold text-teal-700 hover:text-teal-900 hover:underline">
                        هل نسيت كلمة المرور؟
                    </a>
                @endif
            </div>
        </form>
</div>
@endsection
