<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketStateSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ticket_states')->insert([
            ['name' => 'معلقة',  'description' => 'تذكرة معلقة'],
            ['name' => 'مكتملة', 'description' => 'تذكرة مكتملة'],
            ['name' => 'ملغاة',  'description' => 'تذكرة ملغاة'],
            ['name' => 'مدفوعة', 'description' => 'تذكرة مدفوعة'],
        ]);
    }
}
