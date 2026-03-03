<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkingTicketSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('working_tickets')->insert([
            [
                'truck_id'   => 5,
                'driver_id'  => 5,
                'user_id'    => 1,
                'type'       => 1,            // تذكرة عمل شهرية
                'value'      => 50000,
                'expired_at' => '2024-12-31',
                'is_paid'    => true,
                'paid_at'    => '2024-01-10',
                'created_at' => '2024-01-10',
            ],
        ]);
    }
}
