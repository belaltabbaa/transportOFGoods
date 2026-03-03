<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MonitoringPointSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('monitoring_points')->insert([
            ['name' => 'نقطة مراقبة دمشق الشرقية', 'governorate' => 'دمشق', 'location' => 'طريق المطار', 'is_active' => true],
            ['name' => 'نقطة مراقبة حلب الغربية',  'governorate' => 'حلب',  'location' => 'طريق اذنا',   'is_active' => true],
            ['name' => 'نقطة مراقبة حمص الشمالية', 'governorate' => 'حمص',  'location' => 'طريق حماه',   'is_active' => true],
            ['name' => 'نقطة مراقبة درعا',          'governorate' => 'درعا', 'location' => 'طريق بصرى',   'is_active' => false],
        ]);
    }
}
