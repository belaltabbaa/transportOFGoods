<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoadingTicketSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('loading_tickets')->insert([
            [
                'truck_id'     => 1,
                'driver_id'    => 1,
                'load_id'      => 2,
                'user_id'      => 1,
                'regticket_id' => 1,
                'type'         => 14, // تذكرة تحميل عمومي
                'value'        => 5000,
                'state'        => 2,  // مكتملة
                'is_paid'      => true,
                'paid_at'      => $now,
            ],
            [
                'truck_id'     => 4,
                'driver_id'    => 4,
                'load_id'      => 3,
                'user_id'      => 2,
                'regticket_id' => 4,
                'type'         => 14,
                'value'        => 5000,
                'state'        => 1, // معلقة
                'is_paid'      => false,
                'paid_at'      => null,
            ],
        ]);
    }
}
