<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoadSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('loads')->insert([
            [
                'center_id'            => 1,
                'goods_id'             => 1,
                'pattern'              => 'عادي',
                'load_place'           => 'دمشق',
                'unload_place'         => 'حلب',
                'sender_id'            => 1,
                'receiver_id'          => 2,
                'required_truck_type'  => 3, // نقالة
                'required_truck_count' => 1,
                'state_id'             => 1, // جديد
                'created_by'           => 1,
            ],
            [
                'center_id'            => 1,
                'goods_id'             => 2,
                'pattern'              => 'سريع',
                'load_place'           => 'حمص',
                'unload_place'         => 'دمشق',
                'sender_id'            => 2,
                'receiver_id'          => 3,
                'required_truck_type'  => 4, // قلاب
                'required_truck_count' => 2,
                'state_id'             => 2, // مكتمل
                'created_by'           => 1,
            ],
            [
                'center_id'            => 2,
                'goods_id'             => 5,
                'pattern'              => 'عادي',
                'load_place'           => 'حلب',
                'unload_place'         => 'اللاذقية',
                'sender_id'            => 2,
                'receiver_id'          => 5,
                'required_truck_type'  => 2, // مبردة
                'required_truck_count' => 1,
                'state_id'             => 3, // إيقاف مؤقت
                'created_by'           => 2,
            ],
        ]);
    }
}
