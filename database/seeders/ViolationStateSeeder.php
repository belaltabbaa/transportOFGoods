<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViolationStateSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('violation_states')->insert([
            ['name' => 'معلقة'],
            ['name' => 'مسددة'],
            ['name' => 'ملغاة'],
        ]);
    }
}
