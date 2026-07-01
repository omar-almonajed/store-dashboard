<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DishesTableSeeder extends Seeder
{
    public function run()
    {
        $dishes = [
    ['name' => 'كبسة دجاج', 'description' => 'طبق أرز مع دجاج وتوابل سعودية', 'price' => 50, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'شاورما لحم', 'description' => 'شاورما لحم مع خبز عربي وصلصة طحينة', 'price' => 40, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'فتوش', 'description' => 'سلطة لبنانية مع خضروات طازجة ونعناع', 'price' => 25, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'حمص بالطحينة', 'description' => 'حمص مهروس مع طحينة وزيت زيتون', 'price' => 20, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مقلوبة', 'description' => 'طبق أرز مع باذنجان وخضروات ولحم', 'price' => 55, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'كبة مقلية', 'description' => 'كبة بالبرغل محشية باللحم والمقلية', 'price' => 45, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مندي لحم', 'description' => 'طبق مندي لحم مع أرز وتوابل يمنية', 'price' => 60, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سلطة تبولة', 'description' => 'سلطة البرغل مع البقدونس والطماطم', 'price' => 25, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'شوربة عدس', 'description' => 'شوربة العدس الصحية مع توابل', 'price' => 20, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'فلافل', 'description' => 'كرات الفلافل المقلية مع حمص وصلصة', 'price' => 30, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'بيتزا مارغريتا', 'description' => 'بيتزا بالجبن والطماطم والريحان', 'price' => 50, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سباغيتي بولونيز', 'description' => 'معكرونة سباغيتي مع صلصة لحم', 'price' => 55, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سلطة قيصر', 'description' => 'سلطة الخس مع الدجاج وصلصة قيصر', 'price' => 40, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'برجر لحم', 'description' => 'برجر لحم مع خبز وسلطة', 'price' => 60, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'ستيك مشوي', 'description' => 'شريحة لحم مشوية مع خضروات', 'price' => 85, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'كباب حلبي', 'description' => 'كباب لحم متبل ومشوي على الفحم', 'price' => 70, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'بطاطا مقلية', 'description' => 'بطاطا مقلية مقرمشة', 'price' => 20, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سمك مشوي', 'description' => 'سمك طازج مشوي مع ليمون', 'price' => 75, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مقبلات مشكلة', 'description' => 'مجموعة من المقبلات المختلفة', 'price' => 45, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'رز أبيض', 'description' => 'أرز أبيض مسلوق', 'price' => 15, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سلطة يونانية', 'description' => 'خضروات طازجة مع جبنة فيتا', 'price' => 35, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مسقعة', 'description' => 'باذنجان مطبوخ مع صلصة الطماطم واللحم', 'price' => 50, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'شوربة خضار', 'description' => 'شوربة خضار موسمية صحية', 'price' => 25, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'ساندويتش دجاج', 'description' => 'ساندويتش دجاج مشوي مع خبز فرنسي', 'price' => 40, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'ساندويتش لحم', 'description' => 'ساندويتش لحم مع خبز طازج وخضار', 'price' => 45, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'كبسة سمك', 'description' => 'كبسة مع سمك وتوابل عربية', 'price' => 65, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'معجنات مشكلة', 'description' => 'مجموعة معجنات مثل سمبوسة وفطائر', 'price' => 35, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'شاورما دجاج', 'description' => 'شاورما دجاج مع خبز وصلصة', 'price' => 40, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'فطيرة سبانخ', 'description' => 'فطيرة محشوة بالسبانخ والجبن', 'price' => 30, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'بيتزا بيبروني', 'description' => 'بيتزا مع شرائح البيبروني والجبن', 'price' => 60, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مقلوبة دجاج', 'description' => 'طبق مقلوبة مع دجاج وأرز وخضار', 'price' => 55, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'فتة حمص', 'description' => 'طبق حمص مع خبز محمص وصلصة طحينة', 'price' => 35, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'ورق عنب', 'description' => 'ورق عنب محشي بالأرز واللحم', 'price' => 40, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'شوربة دجاج', 'description' => 'شوربة دجاج مع خضار وتوابل', 'price' => 30, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'شوربة الفطر', 'description' => 'شوربة كريمية بالفطر الطازج', 'price' => 30, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'معكرونة ألفريدو', 'description' => 'معكرونة مع صلصة ألفريدو الكريمية', 'price' => 50, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سلطة الجرجير', 'description' => 'سلطة جرجير مع رمان وجبنة', 'price' => 35, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مناقيش زعتر', 'description' => 'خبز مناقيش مع زعتر وزيت زيتون', 'price' => 20, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'مناقيش جبنة', 'description' => 'خبز مناقيش مع جبنة موزاريلا', 'price' => 25, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'برياني دجاج', 'description' => 'أرز برياني مع دجاج وتوابل هندية', 'price' => 60, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'برياني لحم', 'description' => 'أرز برياني مع لحم وتوابل مميزة', 'price' => 70, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'كفتة مشوية', 'description' => 'كفتة لحم متبلة ومشوية على الفحم', 'price' => 55, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'سلطة جرجير', 'description' => 'سلطة جرجير مع صوص الليمون وزيت الزيتون', 'price' => 35, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'دجاج مشوي', 'description' => 'دجاج مشوي مع توابل خاصة', 'price' => 65, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'عصير برتقال', 'description' => 'عصير برتقال طبيعي طازج', 'price' => 15, 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'عصير مانجو', 'description' => 'عصير مانجو طازج ومنعش', 'price' => 20, 'created_at' => now(), 'updated_at' => now()],
];
        DB::table('dishes')->insert($dishes);
    }
}
