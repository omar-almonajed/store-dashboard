<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // جلب التصنيفات وترتيبها بحسب الاسم كمفتاح
        $categories = Category::all()->keyBy('name');

        // المنتجات التجريبية
        $products = [
            // مقبلات
            ['name' => 'حمص', 'description' => 'حمص مطحون مع طحينة.', 'price' => 15, 'category' => 'المقبلات'],
            ['name' => 'بابا غنوج', 'description' => 'باذنجان مشوي مع طحينة.', 'price' => 17, 'category' => 'المقبلات'],
            ['name' => 'بطاطا مقلية', 'description' => 'مقرمشة مع بهارات.', 'price' => 10, 'category' => 'المقبلات'],
            ['name' => 'ورق عنب', 'description' => 'أوراق عنب محشوة بالأرز والخضار.', 'price' => 20, 'category' => 'المقبلات'],
            ['name' => 'سبرينغ رولز', 'description' => 'لفائف مقرمشة بالخضار.', 'price' => 18, 'category' => 'المقبلات'],

            // سلطات
            ['name' => 'تبولة', 'description' => 'برغل وبقدونس وطماطم.', 'price' => 18, 'category' => 'السلطات'],
            ['name' => 'فتوش', 'description' => 'خضار مع سماق وخبز مقلي.', 'price' => 20, 'category' => 'السلطات'],
            ['name' => 'سلطة يونانية', 'description' => 'جبنة فيتا وزيتون وخضار.', 'price' => 22, 'category' => 'السلطات'],
            ['name' => 'سلطة دجاج', 'description' => 'خضار مشوية مع شرائح دجاج.', 'price' => 25, 'category' => 'السلطات'],
            ['name' => 'سلطة سيزر', 'description' => 'خس ودجاج وصوص خاص.', 'price' => 24, 'category' => 'السلطات'],

            // شوربات
            ['name' => 'شوربة عدس', 'description' => 'عدس مطحون مع بهارات.', 'price' => 12, 'category' => 'الشوربات'],
            ['name' => 'شوربة دجاج', 'description' => 'مرق دجاج وخضار.', 'price' => 15, 'category' => 'الشوربات'],
            ['name' => 'شوربة مشروم', 'description' => 'كريمة ومشروم.', 'price' => 17, 'category' => 'الشوربات'],
            ['name' => 'شوربة طماطم', 'description' => 'طماطم طازجة وكريمة.', 'price' => 13, 'category' => 'الشوربات'],

            // الأطباق الرئيسية
            ['name' => 'كبسة دجاج', 'description' => 'دجاج متبل مع أرز.', 'price' => 40, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'منسف لحم', 'description' => 'لحم مع اللبن والأرز.', 'price' => 55, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'مقلوبة', 'description' => 'باذنجان وأرز.', 'price' => 38, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'شاورما لحم', 'description' => 'شاورما مع خبز.', 'price' => 25, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'شاورما دجاج', 'description' => 'شرائح دجاج متبلة.', 'price' => 23, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'بيتزا مارغريتا', 'description' => 'جبنة وطماطم.', 'price' => 28, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'بيتزا خضار', 'description' => 'خضار طازجة.', 'price' => 30, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'برغر دجاج', 'description' => 'خبز، دجاج، خس.', 'price' => 26, 'category' => 'الوجبات الرئيسية'],
            ['name' => 'ستيك لحم', 'description' => 'لحم مشوي مع صوص.', 'price' => 60, 'category' => 'الوجبات الرئيسية'],

            // حلويات
            ['name' => 'كنافة', 'description' => 'قشطة ومكسرات.', 'price' => 22, 'category' => 'الحلويات'],
            ['name' => 'عوامة', 'description' => 'كرات مقلية بالقطر.', 'price' => 15, 'category' => 'الحلويات'],
            ['name' => 'بقلاوة', 'description' => 'عجينة ومكسرات.', 'price' => 18, 'category' => 'الحلويات'],
            ['name' => 'مهلبية', 'description' => 'حليب ونشا.', 'price' => 12, 'category' => 'الحلويات'],
            ['name' => 'تشيز كيك', 'description' => 'جبنة وكريمة.', 'price' => 25, 'category' => 'الحلويات'],

            // مشروبات باردة
            ['name' => 'عصير برتقال', 'description' => 'طازج.', 'price' => 10, 'category' => 'المشروبات'],
            ['name' => 'عصير ليمون نعنع', 'description' => 'بارد ومنعش.', 'price' => 12, 'category' => 'المشروبات'],
            ['name' => 'كوكتيل فواكه', 'description' => 'فواكه مشكلة.', 'price' => 15, 'category' => 'المشروبات'],
            ['name' => 'بيبسي', 'description' => 'مشروب غازي.', 'price' => 8, 'category' => 'المشروبات'],
            ['name' => 'مياه معدنية', 'description' => 'قنينة صغيرة.', 'price' => 5, 'category' => 'المشروبات'],

            // مشروبات ساخنة
            ['name' => 'شاي بالنعناع', 'description' => 'شاي أخضر ونعناع.', 'price' => 7, 'category' => 'المشروبات'],
            ['name' => 'قهوة عربية', 'description' => 'قهوة وبهارات.', 'price' => 10, 'category' => 'المشروبات'],
            ['name' => 'نسكافيه', 'description' => 'قهوة سريعة التحضير.', 'price' => 9, 'category' => 'المشروبات'],
            ['name' => 'كابتشينو', 'description' => 'حليب ورغوة.', 'price' => 13, 'category' => 'المشروبات'],
        ];

        foreach ($products as $p) {
            if (!isset($categories[$p['category']])) {
                // تجاهل المنتج إذا لم يتم العثور على التصنيف
                continue;
            }

            Product::create([
                'name'        => $p['name'],
                'description' => $p['description'],
                'price'       => $p['price'],
                'image'       => null,
                'category_id' => $categories[$p['category']]->id,
            ]);
        }
    }
}
