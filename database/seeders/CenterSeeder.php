<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('centers')->insert([
            ['name' => 'مركز دمشق الرئيسي', 'governorate' => 'دمشق', 'admin' => 'أحمد محمد'],
            ['name' => 'مركز حلب',           'governorate' => 'حلب',   'admin' => 'محمد خالد'],
            ['name' => 'مركز حمص',           'governorate' => 'حمص',   'admin' => 'علي حسن'],
        ]);
    }
}
