<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'المقبلات',
            'السلطات',
            'الوجبات الرئيسية',
            'الشاورما',
            'البيتزا',
            'الحلويات',
            'المشروبات',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'description' => null, // يمكنك تعديل هذا لاحقًا لو أردت وصف لكل تصنيف
            ]);
        }
    }
}
