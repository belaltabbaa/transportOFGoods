<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegistrationTicketSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('registration_tickets')->insert([
            [
                'truck_id'        => 1,
                'driver_id'       => 1,
                'user_id'         => 1,
                'type'            => 17,
                'value'           => 5000,
                'is_fixed'        => false,
                'fixed_days_count'=> null,
                'state'           => 2,
                'is_paid'         => true,
                'paid_at'         => $now,
            ],
            [
                'truck_id'        => 2,
                'driver_id'       => 2,
                'user_id'         => 1,
                'type'            => 17,
                'value'           => 5000,
                'is_fixed'        => false,
                'fixed_days_count'=> null,
                'state'           => 2,
                'is_paid'         => true,
                'paid_at'         => $now,
            ],
            [
                'truck_id'        => 3,
                'driver_id'       => 3,
                'user_id'         => 2,
                'type'            => 17,
                'value'           => 5000,
                'is_fixed'        => true,
                'fixed_days_count'=> 7,
                'state'           => 1,
                'is_paid'         => false,
                'paid_at'         => null,
            ],
            [
                'truck_id'        => 4,
                'driver_id'       => 4,
                'user_id'         => 1,
                'type'            => 17,
                'value'           => 5000,
                'is_fixed'        => false,
                'fixed_days_count'=> null,
                'state'           => 2,
                'is_paid'         => true,
                'paid_at'         => $now,
            ],
            [
                'truck_id'        => 5,
                'driver_id'       => 5,
                'user_id'         => 1,
                'type'            => 17,
                'value'           => 5000,
                'is_fixed'        => false,
                'fixed_days_count'=> null,
                'state'           => 2,
                'is_paid'         => true,
                'paid_at'         => $now,
            ],
        ]);
    }
}
