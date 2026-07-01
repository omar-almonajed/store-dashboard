<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>صفحة - {{ config('app.name', 'مشروعي') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100 font-sans" x-data="{ open: false }">

    <!-- الهيدر -->
    <header class="bg-white border-b shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- الشعار -->
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600 hover:text-blue-700 flex items-center" aria-label="الصفحة الرئيسية">
                    🍽️ <span class="ml-2 rtl:ml-0 rtl:mr-2">مطعمي</span>
                </a>

                <!-- روابط سطح المكتب -->
                <nav class="hidden md:flex items-center space-x-6 rtl:space-x-reverse text-sm font-medium text-gray-700" role="navigation" aria-label="روابط الموقع">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">لوحة التحكم</a>
                    <a href="{{ route('dishes.index') }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">الأطباق</a>
                    <a href="{{ route('reservations.index') }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">الحجوزات</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">الملف الشخصي</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 rounded" aria-label="تسجيل خروج">تسجيل خروج</button>
                    </form>
                </nav>

                <!-- زر موبايل -->
                <div class="md:hidden">
                    <button @click="open = !open" aria-label="قائمة التنقل" aria-expanded="false" :aria-expanded="open.toString()" class="text-gray-600 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path :class="{ 'hidden': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{ 'hidden': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- قائمة الجوال -->
            <div x-show="open" @click.away="open = false" x-transition class="md:hidden mt-2 bg-white rounded shadow p-4 space-y-3" role="menu" aria-label="قائمة التنقل الجوال">
                <a href="{{ route('dashboard') }}" class="block text-gray-700 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded" role="menuitem">لوحة التحكم</a>
                <a href="{{ route('dishes.index') }}" class="block text-gray-700 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded" role="menuitem">الأطباق</a>
                <a href="{{ route('reservations.index') }}" class="block text-gray-700 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded" role="menuitem">الحجوزات</a>
                <a href="{{ route('profile.edit') }}" class="block text-gray-700 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded" role="menuitem">الملف الشخصي</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-right text-red-500 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 rounded" role="menuitem" aria-label="تسجيل خروج">تسجيل خروج</button>
                </form>
            </div>
        </div>
    </header>

    <!-- محتوى الصفحة -->
    <main class="max-w-7xl mx-auto p-6">
        {{ $slot }}
    </main>

    <!-- الفوتر -->
    <footer class="text-center text-gray-500 p-4 mt-8 select-none">
        جميع الحقوق محفوظة &copy; {{ date('Y') }} - {{ config('app.name', 'مشروعي') }}
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
