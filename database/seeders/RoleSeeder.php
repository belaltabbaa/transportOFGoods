<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'admin',          'guard_name' => 'web', 'description' => 'مدير النظام'],
            ['name' => 'center_manager', 'guard_name' => 'web', 'description' => 'مدير مركز'],
            ['name' => 'ticket_officer', 'guard_name' => 'web', 'description' => 'موظف تذاكر'],
            ['name' => 'user',           'guard_name' => 'web', 'description' => 'مستخدم'],
        ]);
    }
}
