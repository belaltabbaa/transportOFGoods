<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruckTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('truck_types')->insert([
            ['name' => 'صهريج',  'description' => 'نقل السوائل'],
            ['name' => 'مبردة',  'description' => 'نقل المواد المبردة'],
            ['name' => 'نقالة',  'description' => 'نقل البضائع العامة'],
            ['name' => 'قلاب',   'description' => 'نقل المواد السائبة'],
            ['name' => 'حاويات', 'description' => 'نقل الحاويات'],
        ]);
    }
}
