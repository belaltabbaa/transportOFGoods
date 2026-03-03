<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dests')->insert([
            ['type' => 'مرسل',       'name' => 'شركة الأغذية المتحدة',    'phone' => '0111111111', 'address' => 'دمشق - المزة'],
            ['type' => 'مستقبل',     'name' => 'مستودعات حلب المركزية',   'phone' => '0212222222', 'address' => 'حلب - الشيخ مقصود'],
            ['type' => 'جهة تعامل',  'name' => 'الشركة السورية للنقل',    'phone' => '0113333333', 'address' => 'دمشق - باب توما'],
            ['type' => 'مرسل',       'name' => 'مصنع الإسمنت بحمص',      'phone' => '0314444444', 'address' => 'حمص - منطقة الصناعة'],
            ['type' => 'مستقبل',     'name' => 'ميناء اللاذقية',          'phone' => '0415555555', 'address' => 'اللاذقية - الميناء'],
        ]);
    }
}
