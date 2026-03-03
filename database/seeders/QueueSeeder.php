<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QueueSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('queue')->insert([
            [
                'center_id'      => 1,
                'truck_id'       => 1,
                'regticket_id'   => 1,
                'queue_index'    => 1,
                'queue_style_id' => 1, // تسلسلي
                'state'          => 2, // فعال
            ],
            [
                'center_id'      => 1,
                'truck_id'       => 2,
                'regticket_id'   => 2,
                'queue_index'    => 2,
                'queue_style_id' => 1,
                'state'          => 2,
            ],
            [
                'center_id'      => 2,
                'truck_id'       => 4,
                'regticket_id'   => 4,
                'queue_index'    => 3,
                'queue_style_id' => 2, // أولوية
                'state'          => 2,
            ],
            [
                'center_id'      => 1,
                'truck_id'       => 5,
                'regticket_id'   => 5,
                'queue_index'    => 4,
                'queue_style_id' => 1,
                'state'          => 2,
            ],
        ]);
    }
}
