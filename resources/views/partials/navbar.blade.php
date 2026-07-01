<nav class="navbar navbar-expand-lg navbar-dark bg-dark" dir="rtl">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">تطبيق الحجز</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="تبديل التنقل">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0"> <!-- استبدلت me-auto بـ ms-auto لدعم RTL -->
                @auth
                    <li class="nav-item"><a class="nav-link" href="/dashboard">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="/dishes">الأطباق</a></li>
                    <li class="nav-item"><a class="nav-link" href="/reservations">حجوزاتي</a></li>
                    <li class="nav-item"><a class="nav-link" href="/profile">الملف الشخصي</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-link nav-link p-0" type="submit" style="text-decoration: none;">تسجيل الخروج</button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li class="nav-item"><a class="nav-link" href="/login">تسجيل الدخول</a></li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
