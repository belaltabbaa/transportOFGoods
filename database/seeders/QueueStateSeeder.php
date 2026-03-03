<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QueueStateSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('queue_states')->insert([
            ['name' => 'متوقف'],
            ['name' => 'فعال'],
            ['name' => 'مشطوب'],
        ]);
    }
}
