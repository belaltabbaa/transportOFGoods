<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GoodsTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('goods_types')->insert([
            ['code' => 'FOOD', 'name' => 'مواد غذائية'],
            ['code' => 'CONS', 'name' => 'مواد بناء'],
            ['code' => 'CHEM', 'name' => 'مواد كيميائية'],
            ['code' => 'FUEL', 'name' => 'وقود'],
            ['code' => 'AGRI', 'name' => 'منتجات زراعية'],
            ['code' => 'MACH', 'name' => 'آلات ومعدات'],
            ['code' => 'TEXT', 'name' => 'منسوجات'],
        ]);
    }
}
