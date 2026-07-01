<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dish;

class DishSeeder extends Seeder
{
    public function run()
    {
        Dish::create([
            'name' => 'كبسة دجاج',
            'description' => 'طبق كبسة بالدجاج مع التوابل العربية',
            'price' => 15000,
            'category_id' => 1, // تأكد أن التصنيف موجود
        ]);

        Dish::create([
            'name' => 'شوربة عدس',
            'description' => 'شوربة عدس ساخنة ولذيذة',
            'price' => 7000,
            'category_id' => 2,
        ]);
    }
}
