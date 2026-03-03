<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialTransactionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('financial_transactions')->insert([
            [
                'transaction_number' => 'TRX001',
                'ticket_id'          => 1,
                'ticket_source'      => 'تسجيل',
                'amount'             => 5000,
                'payment_method'     => 'نقدي',
                'received_by'        => 1,
                'receipt_printed'    => true,
                'receipt_number'     => 'RCPT001',
                'notes'              => 'تذكرة تسجيل شاحنة DAM 1234',
            ],
            [
                'transaction_number' => 'TRX002',
                'ticket_id'          => 2,
                'ticket_source'      => 'تسجيل',
                'amount'             => 5000,
                'payment_method'     => 'نقدي',
                'received_by'        => 1,
                'receipt_printed'    => true,
                'receipt_number'     => 'RCPT002',
                'notes'              => 'تذكرة تسجيل',
            ],
            [
                'transaction_number' => 'TRX003',
                'ticket_id'          => 1,
                'ticket_source'      => 'مبيت',
                'amount'             => 2000,
                'payment_method'     => 'نقدي',
                'received_by'        => 1,
                'receipt_printed'    => true,
                'receipt_number'     => 'RCPT002',
                'notes'              => 'رسوم مبيت لليلة واحدة',
            ],
            [
                'transaction_number' => 'TRX004',
                'ticket_id'          => null,
                'ticket_source'      => 'مرور',
                'amount'             => 10000,
                'payment_method'     => 'تحويل',
                'received_by'        => 1,
                'receipt_printed'    => true,
                'receipt_number'     => 'RCPT003',
                'notes'              => 'تسوية مخالفة تذكرة مرور',
            ],
        ]);
    }
}
