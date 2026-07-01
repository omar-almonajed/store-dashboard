<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // المفتاح الأساسي
            $table->string('name'); // اسم المنتج
            $table->text('description')->nullable(); // وصف المنتج (اختياري)
            $table->decimal('price', 8, 2); // السعر بدقة 8 خانات، 2 بعد الفاصلة
            $table->string('image')->nullable(); // مسار الصورة (اختياري)
            
            // العلاقة مع جدول التصنيفات (categories)
            $table->foreignId('category_id')
                  ->constrained()
                  ->onDelete('cascade'); // حذف المنتجات المرتبطة عند حذف التصنيف
            
            $table->timestamps(); // created_at و updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
