<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QueueStyleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('queue_styles')->insert([
            ['name' => 'تسلسلي'],
            ['name' => 'أولوية'],
            ['name' => 'محجوز'],
        ]);
    }
}
