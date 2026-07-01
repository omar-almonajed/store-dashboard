<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dish extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'category_id', 'image_path',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Accessor: $dish->image_url
     * يحاول إيجاد الصورة داخل public/storage/dishes
     * يدعم قيم image_path على شكل:
     *  - "dishes/filename.jpg"
     *  - "filename" أو "filename_without_ext"
     *  - رابط خارجي (http/https)
     * لو لم يجد، يرجع صورة افتراضية أو Unsplash fallback.
     */
    public function getImageUrlAttribute()
    {
        // بدون قيمة
        if (! $this->image_path) {
            return asset('images/default-dish.png'); // أنصح تضع ملف default-dish.png في public/images
        }

        $value = $this->image_path;

        // لو قيمة URL مباشرة
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        // إذا القيمة تبدأ ب 'storage/' أو 'public/storage/' أو 'dishes/' أو 'storage/dishes/'
        // نطوّعها للوصول إلى public/storage/...
        $clean = $value;
        $clean = preg_replace('#^public/#', '', $clean);
        $clean = preg_replace('#^storage/#', '', $clean);

        // لو الاسم يحتوي مجلد (مثلاً 'dishes/filename.jpg') نتحقق مباشرة
        if (strpos($clean, '/') !== false) {
            $try = public_path('storage/' . $clean);
            if (file_exists($try)) {
                return asset('storage/' . $clean);
            }
        }

        // إذا هنا فقط اسم الملف بدون مجلد أو بدون امتداد:
        $basename = pathinfo($clean, PATHINFO_FILENAME);
        $dir = 'dishes';
        $extensions = ['jpg','jpeg','png','webp','gif'];

        // جرب أولاً public/storage/dishes/basename.ext
        foreach ($extensions as $ext) {
            $rel = "storage/{$dir}/{$basename}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }

        // جرب storage_path (نقطة أخرى)
        foreach ($extensions as $ext) {
            $candidate = storage_path("app/public/{$dir}/{$basename}.{$ext}");
            if (file_exists($candidate)) {
                return asset("storage/{$dir}/{$basename}.{$ext}");
            }
        }

        // أخيراً، استخدم Unsplash كـ fallback حسب اسم الطبق
        return 'https://source.unsplash.com/400x300/?' . urlencode($this->name);
    }
}
