<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            [
                'name' => 'الكتب التعليمية والدراسية',
                'description' => 'الكتب الخارجية لجميع المراحل التعليمية ودور النشر المعتمدة.',
                'sort_order' => 1,
                'children' => [
                    ['name' => 'كتب تأسيس الأطفال (KG)', 'description' => 'كتب تأسيس الحروف والأرقام واللغات لمرحلة رياض الأطفال.'],
                    ['name' => 'المرحلة الابتدائية', 'description' => 'الكتب الخارجية للمرحلة الابتدائية بجميع صفوفها.'],
                    ['name' => 'المرحلة الإعدادية', 'description' => 'كتب الشرح والتدريبات للمرحلة الإعدادية.'],
                    ['name' => 'المرحلة الثانوية', 'description' => 'كتب ومراجعات الثانوية العامة للشعبتين العلمية والأدبية.'],
                    ['name' => 'التعليم الأزهري', 'description' => 'كتب ومراجعات المعاهد الأزهرية لمختلف المراحل.'],
                    ['name' => 'المراجعات النهائية والامتحانات', 'description' => 'بوكليت المراجعات والامتحانات النهائية.'],
                ],
            ],
            [
                'name' => 'الأدوات المدرسية والمكتبية',
                'description' => 'مستلزمات الدراسة والمكاتب من كراسات وأقلام وأدوات هندسية.',
                'sort_order' => 2,
                'children' => [
                    ['name' => 'كراسات وكشاكيل', 'description' => 'كراسات وكشاكيل سلك وعادية بمقاسات متنوعة.'],
                    ['name' => 'أقلام وأدوات هندسية', 'description' => 'أقلام جاف ورصاص وألوان وأدوات هندسية.'],
                    ['name' => 'حقائب ومقالم مدرسية', 'description' => 'شنط مدرسية ومقالم بتصميمات متنوعة.'],
                ],
            ],
            [
                'name' => 'البخور والعطور',
                'description' => 'تشكيلة مختارة من البخور الطبيعي والمعمول والمباخر والعطور الشرقية.',
                'sort_order' => 3,
                'children' => [
                    ['name' => 'بخور العود والمعمول', 'description' => 'بخور عود ملكي ومعمول فاخر بروائح ثابتة.'],
                    ['name' => 'المباخر والفحم', 'description' => 'مباخر خشبية وكهربائية وفحم سريع الاشتعال.'],
                    ['name' => 'المسك والعطور الشرقية', 'description' => 'مسك الطهارة ودهن العود والزيوت العطرية.'],
                ],
            ],
            [
                'name' => 'الكتب الدينية والثقافية',
                'description' => 'المصاحف الشريفة وكتب التفسير والأذكار والثقافة العامة.',
                'sort_order' => 4,
                'children' => [
                    ['name' => 'المصاحف الشريفة', 'description' => 'مصاحف بمقاسات وألوان متنوعة مع التجويد.'],
                    ['name' => 'كتب التفسير والأذكار', 'description' => 'كتب التفسير والحديث وحصن المسلم والأذكار.'],
                ],
            ],
            [
                'name' => 'الهدايا والإكسسوارات',
                'description' => 'أطقم الهدايا والفواصل والمستلزمات المتنوعة.',
                'sort_order' => 5,
                'children' => [
                    ['name' => 'أطقم هدايا ومصاحف', 'description' => 'بوكسات هدايا تجمع المصاحف والبخور والسبح.'],
                    ['name' => 'فواصل كتب وإكسسوارات', 'description' => 'فواصل كتب ومذكرات وتنظيم مكتبي.'],
                ],
            ],
        ];

        foreach ($tree as $item) {
            $parent = ProductCategory::create([
                'name' => $item['name'],
                'description' => $item['description'],
                'status' => true,
                'sort_order' => $item['sort_order'],
                'parent_id' => null,
            ]);

            foreach ($item['children'] as $index => $child) {
                ProductCategory::create([
                    'name' => $child['name'],
                    'description' => $child['description'],
                    'status' => true,
                    'sort_order' => $index + 1,
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
