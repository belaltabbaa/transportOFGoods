<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoadStateSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('load_states')->insert([
            ['name' => 'جديد'],
            ['name' => 'مكتمل'],
            ['name' => 'إيقاف مؤقت'],
            ['name' => 'إلغاء حمل'],
        ]);
    }
}
