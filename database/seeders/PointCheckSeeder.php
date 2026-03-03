<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PointCheckSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('point_checks')->insert([
            [
                'point_id'   => 1,
                'truck_id'   => 1,
                'driver_id'  => 1,
                'check_time' => '2024-01-15 10:30:00',
                'checked_by' => 1,
            ],
            [
                'point_id'   => 2,
                'truck_id'   => 3,
                'driver_id'  => 3,
                'check_time' => '2024-01-16 14:45:00',
                'checked_by' => 2,
            ],
            [
                'point_id'   => 1,
                'truck_id'   => 5,
                'driver_id'  => 5,
                'check_time' => '2024-01-17 09:15:00',
                'checked_by' => 1,
            ],
        ]);
    }
}
