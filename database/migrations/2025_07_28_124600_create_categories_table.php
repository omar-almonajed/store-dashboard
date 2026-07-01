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
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // المفتاح الأساسي (auto-increment)
            $table->string('name'); // اسم التصنيف
            $table->text('description')->nullable(); // وصف التصنيف، اختياري
            $table->timestamps(); // حقول created_at و updated_at تلقائية
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
