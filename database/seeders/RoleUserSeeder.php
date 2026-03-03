<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = DB::table('roles')->pluck('id', 'name');

        DB::table('model_has_roles')->insert([
            ['role_id' => $roles['admin'],          'model_type' => 'App\\Models\\User', 'model_id' => 1],
            ['role_id' => $roles['center_manager'], 'model_type' => 'App\\Models\\User', 'model_id' => 2],
            ['role_id' => $roles['ticket_officer'], 'model_type' => 'App\\Models\\User', 'model_id' => 3],
            ['role_id' => $roles['center_manager'], 'model_type' => 'App\\Models\\User', 'model_id' => 4],
        ]);
    }
}
