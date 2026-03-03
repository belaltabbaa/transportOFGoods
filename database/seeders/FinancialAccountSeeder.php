<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialAccountSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('financial_accounts')->insert([
            ['account_name' => 'الإيرادات اليومية', 'account_type' => 'إيرادات',  'balance' => 500000, 'center_id' => 1],
            ['account_name' => 'مصاريف التشغيل',    'account_type' => 'مصروفات', 'balance' => 200000, 'center_id' => 1],
            ['account_name' => 'مخالفات',            'account_type' => 'إيرادات',  'balance' => 15000,  'center_id' => 1],
            ['account_name' => 'إيرادات مركز حلب',  'account_type' => 'إيرادات',  'balance' => 300000, 'center_id' => 2],
        ]);
    }
}
