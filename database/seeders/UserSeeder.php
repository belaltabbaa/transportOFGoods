<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $hashedPassword = Hash::make('123456');

        DB::table('users')->insert([
            [
                'username'  => 'admin',
                'password'  => $hashedPassword,
                'acc_name'  => 'مدير النظام',
                'center_id' => 1,
            ],
            [
                'username'  => 'manager1',
                'password'  => $hashedPassword,
                'acc_name'  => 'مدير مركز دمشق',
                'center_id' => 1,
            ],
            [
                'username'  => 'employee1',
                'password'  => $hashedPassword,
                'acc_name'  => 'موظف دمشق',
                'center_id' => 1,
            ],
            [
                'username'  => 'manager2',
                'password'  => $hashedPassword,
                'acc_name'  => 'مدير مركز حلب',
                'center_id' => 2,
            ],
        ]);
    }
}
