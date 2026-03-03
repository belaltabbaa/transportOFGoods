<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PassTicketSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('pass_tickets')->insert([
            [
                'loadticket_id'           => 1,
                'user_id'                 => 1,
                'type'                    => 7,    // تذكرة مرور محملة
                'value'                   => 20000,
                'third_country_approval'  => false,
                'state'                   => 2,    // مكتملة
                'is_paid'                 => true,
                'paid_at'                 => $now,
            ],
            [
                'loadticket_id'           => 2,
                'user_id'                 => 2,
                'type'                    => 8,
                'value'                   => 30000,
                'third_country_approval'  => false,
                'state'                   => 1,    // معلقة
                'is_paid'                 => false,
                'paid_at'                 => null,
            ],
        ]);
    }
}
