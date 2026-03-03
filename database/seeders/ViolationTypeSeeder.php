<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViolationTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('violation_types')->insert([
            ['category' => 'عدم وقوف',              'description' => 'عدم الوقوف عند نقاط المراقبة', 'fine_value' => 5000],
            ['category' => 'عدم وجود تذكرة مرور',  'description' => 'عدم حمل تذكرة مرور سارية',      'fine_value' => 10000],
            ['category' => 'مخالفة تعليمات',         'description' => 'عدم الالتزام بتعليمات الدور',  'fine_value' => 3000],
            ['category' => 'مخالفات القبان',         'description' => 'تجاوز الوزن المسموح',           'fine_value' => 15000],
            ['category' => 'رخصة منتهية',            'description' => 'قيادة بشاحنة رخصتها منتهية',   'fine_value' => 20000],
        ]);
    }
}
