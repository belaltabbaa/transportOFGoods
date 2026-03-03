<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('permissions')->insert([
            ['name' => 'dashboard.view',   'guard_name' => 'web'],
            ['name' => 'trucks.manage',    'guard_name' => 'web'],
            ['name' => 'drivers.manage',   'guard_name' => 'web'],
            ['name' => 'companies.manage', 'guard_name' => 'web'],
            ['name' => 'loads.manage',     'guard_name' => 'web'],
            ['name' => 'queue.manage',     'guard_name' => 'web'],
            ['name' => 'tickets.manage',   'guard_name' => 'web'],
            ['name' => 'violations.manage','guard_name' => 'web'],
            ['name' => 'finance.manage',   'guard_name' => 'web'],
            ['name' => 'reports.view',     'guard_name' => 'web'],
            ['name' => 'system.manage',    'guard_name' => 'web'],
        ]);
    }
}
