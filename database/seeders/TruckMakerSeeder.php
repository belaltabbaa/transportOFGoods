<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruckMakerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('truck_makers')->insert([
            ['name' => 'مرسيدس'],
            ['name' => 'مان'],
            ['name' => 'سكانيا'],
            ['name' => 'فولفو'],
            ['name' => 'رينو'],
            ['name' => 'كتربلر'],
            ['name' => 'هيونداي'],
            ['name' => 'شاحنات صينية'],
        ]);
    }
}
