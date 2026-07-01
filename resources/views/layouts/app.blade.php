<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>مطعم الذوق الرفيع</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800">
    <div class="site-shell">

        <!-- شريط التنقل -->
        <nav class="site-nav sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <!-- شعار -->
                    <div class="flex-shrink-0">
                        <a href="{{ url('/') }}" class="site-brand text-xl hover:text-yellow-100">
                            {{ config('app.name', 'Laravel') }}
                        </a>
                    </div>

                    <!-- زر الهامبرغر (للشاشات الصغيرة) -->
                    <div class="md:hidden">
                        <button id="menu-button" class="text-white focus:outline-none" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- روابط القائمة (للشاشات الكبيرة) -->
                    <div id="menu" class="hidden md:flex space-x-8 rtl:space-x-reverse items-center">
                        @auth
                            <a href="{{ route('dishes.index') }}" class="site-link text-sm rounded-lg px-3 py-2 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                                الأطباق
                            </a>
                            <a href="{{ route('reservations.index') }}" class="site-link text-sm rounded-lg px-3 py-2 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                                حجوزاتي
                            </a>
                            <a href="{{ route('profile.edit') }}" class="site-link text-sm rounded-lg px-3 py-2 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                                الملف الشخصي
                            </a>
                        @endauth
                    </div>

                    <!-- تسجيل الدخول / اسم المستخدم -->
                    <div class="hidden md:flex items-center space-x-6 rtl:space-x-reverse border-l border-white/20 pl-6">
                        @guest
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="px-4 py-2 bg-amber-400 text-slate-950 font-bold rounded-xl shadow-lg hover:bg-amber-300 transition duration-300 focus:outline-none focus:ring-2 focus:ring-amber-300">
                                    تسجيل الدخول
                                </a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="ml-4 text-sm text-white/90 hover:text-amber-100 font-semibold transition duration-300 focus:outline-none focus:ring-2 focus:ring-amber-200 rounded-lg px-3 py-2 hover:bg-white/10">
                                    إنشاء حساب
                                </a>
                            @endif
                        @else
                            <span class="rounded-full bg-white/10 px-3 py-2 text-sm text-white font-semibold">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-red-100 hover:text-red-50 font-bold transition duration-300 focus:outline-none focus:ring-2 focus:ring-red-200 rounded-lg px-3 py-2 hover:bg-white/10">
                                    تسجيل الخروج
                                </button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>

            <!-- روابط القائمة (للشاشات الصغيرة) -->
            <div id="mobile-menu" class="hidden md:hidden px-4 pt-2 pb-4 space-y-2 bg-white/10 backdrop-blur border-t border-white/10">
                @auth
                    <a href="{{ route('dishes.index') }}" class="block rounded-xl px-3 py-2 font-semibold text-white/95 transition duration-300 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                        الأطباق
                    </a>
                    <a href="{{ route('reservations.index') }}" class="block rounded-xl px-3 py-2 font-semibold text-white/95 transition duration-300 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                        حجوزاتي
                    </a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 font-semibold text-white/95 transition duration-300 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                        الملف الشخصي
                    </a>
                @endauth

                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2 font-semibold text-white/95 transition duration-300 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                            تسجيل الدخول
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block rounded-xl px-3 py-2 font-semibold text-white/95 transition duration-300 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/80">
                            إنشاء حساب
                        </a>
                    @endif
                @endguest

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-left text-rose-100 hover:text-white font-bold px-3 py-2 rounded-xl transition duration-300 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-rose-200">
                            تسجيل الخروج
                        </button>
                    </form>
                @endauth
            </div>
        </nav>

        <!-- المحتوى الرئيسي -->
        <main class="flex-grow page-wrap py-8 sm:py-10">
            @yield('content')
        </main>

        <!-- التذييل -->
        <footer class="site-footer py-5 text-center text-sm text-slate-600 select-none">
            تم التصميم بواسطة <span class="font-bold text-teal-700">عُمَر المنجد</span>
        </footer>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuButton = document.getElementById('menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        menuButton?.addEventListener('click', function () {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuButton.setAttribute('aria-expanded', (!isHidden).toString());
        });
    });
    </script>

</body>
</html>
