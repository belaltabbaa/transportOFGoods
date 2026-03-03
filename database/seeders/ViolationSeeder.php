<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViolationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('violations')->insert([
            [
                'truck_id'          => 6,
                'driver_id'         => 1,
                'violation_type_id' => 5, // رخصة منتهية
                'center_id'         => 1,
                'state'             => 1, // معلقة
                'ban_start_date'    => '2024-01-01',
                'ban_end_date'      => '2024-03-01',
                'created_by'        => 1,
            ],
            [
                'truck_id'          => 2,
                'driver_id'         => 2,
                'violation_type_id' => 2, // عدم وجود تذكرة مرور
                'center_id'         => 1,
                'state'             => 2, // مسددة
                'ban_start_date'    => '2024-01-15',
                'ban_end_date'      => '2024-01-30',
                'created_by'        => 1,
            ],
        ]);
    }
}
