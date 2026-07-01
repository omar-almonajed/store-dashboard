@extends('layouts.app')

@section('content')
<div dir="rtl" class="page-card mx-auto max-w-3xl p-5 sm:p-6 lg:p-8">
    <div class="page-hero mb-8">
        <div class="relative z-10">
            <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">حسابي</span>
            <h2 class="page-title mt-4 text-2xl sm:text-3xl">تعديل الملف الشخصي</h2>
            <p class="page-subtitle">حدّث بياناتك، وغيّر كلمة المرور، أو احذف الحساب من مساحة واحدة مرتبة.</p>
        </div>
    </div>

    @if(session('success'))
        <div id="success-message" class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 transition-opacity duration-500">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6 rounded-2xl border border-slate-100 bg-white/80 p-5 shadow-lg" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="space-y-2">
            <label for="name" class="block text-sm font-semibold text-slate-700">الاسم الكامل</label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                value="{{ old('name', auth()->user()->name) }}" 
                class="w-full rounded-xl border border-slate-200 px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100" 
                required
                autocomplete="name"
            >
        </div>

        <div class="space-y-2">
            <label for="email" class="block text-sm font-semibold text-slate-700">البريد الإلكتروني</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                value="{{ old('email', auth()->user()->email) }}" 
                class="w-full rounded-xl border border-slate-200 px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100" 
                required
                autocomplete="email"
            >
        </div>

        <div class="space-y-2">
            <label for="password" class="block text-sm font-semibold text-slate-700">كلمة المرور الجديدة (اختياري)</label>
            <div class="relative">
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 pr-12 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100" 
                    placeholder="اتركها فارغة إذا لم ترغب بالتغيير"
                    autocomplete="new-password"
                >
                <button 
                    type="button" 
                    onclick="togglePassword('password')" 
                    class="absolute inset-y-0 left-0 px-3 flex items-center text-slate-500 hover:text-slate-800"
                    tabindex="-1"
                >
                    👁️
                </button>
            </div>
        </div>

        <div class="space-y-2">
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">تأكيد كلمة المرور</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation" 
                class="w-full rounded-xl border border-slate-200 px-4 py-3 shadow-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100" 
                placeholder="أعد كتابة كلمة المرور الجديدة"
                autocomplete="new-password"
            >
        </div>

        <div class="flex justify-end">
            <button 
                type="submit" 
                class="rounded-xl bg-teal-700 px-6 py-3 font-bold text-white shadow-lg transition duration-300 hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
            >
                حفظ التغييرات
            </button>
        </div>
    </form>
</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }

    // إخفاء رسالة النجاح تلقائيًا بعد 3 ثواني
    window.addEventListener('DOMContentLoaded', () => {
        const successMessage = document.getElementById('success-message');
        if(successMessage){
            setTimeout(() => {
                successMessage.style.opacity = '0';
                setTimeout(() => successMessage.remove(), 500);
            }, 3000);
        }
    });
</script>
@endsection
