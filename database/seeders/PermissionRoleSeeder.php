<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles       = DB::table('roles')->pluck('id', 'name');
        $permissions = DB::table('permissions')->pluck('id', 'name');

        $adminId   = $roles['admin'];
        $managerId = $roles['center_manager'];
        $officerId = $roles['ticket_officer'];
        $userId    = $roles['user'];

        $allCodes     = ['dashboard.view','trucks.manage','drivers.manage','companies.manage','loads.manage','queue.manage','tickets.manage','violations.manage','finance.manage','reports.view','system.manage'];
        $managerCodes = ['dashboard.view','trucks.manage','drivers.manage','companies.manage','loads.manage','queue.manage','tickets.manage','violations.manage','finance.manage','reports.view'];
        $officerCodes = ['dashboard.view','tickets.manage','queue.manage','loads.manage'];
        $userCodes    = ['dashboard.view'];

        $rows = [];
        foreach ($allCodes     as $code) $rows[] = ['role_id' => $adminId,   'permission_id' => $permissions[$code]];
        foreach ($managerCodes as $code) $rows[] = ['role_id' => $managerId, 'permission_id' => $permissions[$code]];
        foreach ($officerCodes as $code) $rows[] = ['role_id' => $officerId, 'permission_id' => $permissions[$code]];
        foreach ($userCodes    as $code) $rows[] = ['role_id' => $userId,    'permission_id' => $permissions[$code]];

        DB::table('role_has_permissions')->insert($rows);
    }
}
