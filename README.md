# Store Dashboard

نظام إدارة متجر مبني على Laravel 12 لإدارة الأطباق، التصنيفات، الحجوزات، والملف الشخصي للمستخدمين، مع واجهة عربية حديثة وتجربة استخدام واضحة.

## نظرة سريعة

المشروع يوفّر:

- صفحة رئيسية لعرض الأطباق.
- قائمة أطباق مع بحث وفلاتر.
- صفحة تفاصيل لكل طبق مع إمكانية الحجز.
- نظام تسجيل دخول وإنشاء حساب واستعادة كلمة المرور والتحقق من البريد.
- لوحة تحكم للمستخدم بعد تسجيل الدخول.
- صفحة ملف شخصي لتعديل البيانات وتغيير كلمة المرور وحذف الحساب.
- صفحة حجوزات المستخدم مع التعديل والحذف.

## التقنيات المستخدمة

- Laravel 12
- PHP 8.2+
- Blade Templates
- Tailwind CSS
- Vite
- Pest
- MySQL أو SQLite

## المتطلبات

- PHP 8.2 أو أحدث.
- Composer.
- Node.js و npm.
- قاعدة بيانات MySQL أو SQLite.

## التثبيت

1. ثبّت حزم PHP:

   ```bash
   composer install
   ```

2. ثبّت حزم الواجهة الأمامية:

   ```bash
   npm install
   ```

3. انسخ ملف البيئة وأنشئ المفتاح:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. عدّل إعدادات قاعدة البيانات داخل ملف `.env`.

5. نفّذ الهجرات والبيانات التجريبية إن احتجت:

   ```bash
   php artisan migrate --seed
   ```

6. أنشئ رابط التخزين للصور:

   ```bash
   php artisan storage:link
   ```

## التشغيل المحلي

يمكنك تشغيل المشروع بطريقتين:

```bash
php artisan serve
npm run dev
```

أو تشغيل كل شيء دفعة واحدة عبر أمر التطوير الموجود في Composer:

```bash
composer run dev
```

## الاختبارات

تشغيل الاختبارات:

```bash
php artisan test
```

حالة المشروع الحالية:

- `php artisan test` ناجح.
- `npm run build` ناجح.

## المسارات الأساسية

- `/` الصفحة الرئيسية.
- `/dishes` قائمة الأطباق.
- `/dishes/search` البحث عن الأطباق.
- `/dishes/{dish}` تفاصيل الطبق.
- `/dishes/{dish}/reserve` حجز طبق.
- `/login` تسجيل الدخول.
- `/register` إنشاء حساب جديد.
- `/forgot-password` استعادة كلمة المرور.
- `/verify-email` التحقق من البريد.
- `/dashboard` لوحة التحكم.
- `/profile` الملف الشخصي.
- `/reservations` حجوزات المستخدم.

## بنية المشروع

- `app/Http/Controllers` منطق الصفحات والعمليات.
- `app/Http/Requests` التحقق من البيانات.
- `app/Models` نماذج Eloquent.
- `app/Policies` الصلاحيات.
- `database/migrations` بنية قاعدة البيانات.
- `database/seeders` البيانات التجريبية.
- `resources/views` الواجهات.
- `resources/css` الأنماط العامة.
- `resources/js` السلوك التفاعلي.
- `routes/web.php` المسارات الرئيسية.
- `routes/auth.php` مسارات المصادقة.

## ملاحظات تقنية

- حجز الطبق يتطلب تسجيل دخول.
- استعادة كلمة المرور تعتمد على `password_reset_tokens`.
- تعديل البريد في الملف الشخصي يعيد حالة التحقق إلى غير مؤكدة حتى يتم التحقق من البريد من جديد.

## ملاحظات عن الواجهة

- التصميم الحالي عربي واتجاهه من اليمين إلى اليسار.
- تم توحيد الشكل العام لصفحات الموقع الرئيسية وصفحات المصادقة.
- تم اعتماد مكونات Blade مشتركة لتناسق الحقول والأزرار ورسائل الحالة.

## ترخيص

هذا المشروع مبني على Laravel ومخصص للاستخدام والتطوير الداخلي أو التعليمي بحسب حاجة صاحب المشروع.

## نشر على Vercel

يمكن نشر التطبيق على Vercel بطريقتين؛ هنا الإعداد الموصى به لتشغيل تطبيق Laravel كامل على Vercel باستخدام حزمة `@vercel/php`:


```bash
composer install --no-dev --optimize-autoloader && npm ci && npm run build
```



   - `APP_KEY` (يمكن توليده محليًا ثم نسخه)
   - `APP_ENV=production`
   - `APP_URL` (رابط الموقع على Vercel)
   - `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (أو استخدم خدمة DB خارجية)
   - إعدادات البريد `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`

   - لا تُشغّل الميجريشنات مباشرة على Vercel كجزء من عملية البناء؛ نفّذها على قاعدة البيانات الخارجية من بيئة محلية أو CI/CD منفصل.
   - أنشئ `storage` link إن احتجت إلى الوصول للملفات:

```bash
php artisan storage:link
```

   (على Vercel عادة ستستخدم خدمة تخزين سحابي مثل S3 بدل الربط المحلي.)

بعد رفع التغييرات إلى GitHub وربط المشروع مع Vercel، شغّل نشرًا يدويًا من لوحة Vercel أو انتظر النشر التلقائي من الـ push.

## إعداد GitHub Actions للنشر التلقائي

للنشر التلقائي عند كل دفع إلى `main`/`master`، أضفت Workflow جاهز في `.github/workflows/deploy-vercel.yml`.

قبل أن يعمل الـ workflow، أضف هذه الأسرار في إعدادات المستودع (Settings → Secrets → Actions):

- `VERCEL_TOKEN` — توكن حساب Vercel
- `VERCEL_ORG_ID` — معرف المنظمة على Vercel
- `VERCEL_PROJECT_ID` — معرف المشروع على Vercel

اختياريًا، لإجراء الميجريشنات تلقائيًا بعد النشر، أضف أيضًا: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, و`APP_KEY`. راجع الملف `.github/workflows/deploy-vercel.yml` للتفاصيل.
