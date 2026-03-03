<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('companies')->insert([
            [
                'center_id'    => 1,
                'name'         => 'شركة النقل الوطني',
                'manager_name' => 'عمر أحمد',
                'phone'        => '0111234567',
                'manager'      => 'قسم النقل',
                'is_government'=> false,
                'country'      => 'سورية',
                'created_date' => '2020-01-15',
                'is_active'    => true,
            ],
            [
                'center_id'    => 1,
                'name'         => 'شركة الشرق الأوسط للنقل',
                'manager_name' => 'سامر علي',
                'phone'        => '0117654321',
                'manager'      => 'قسم العمليات',
                'is_government'=> false,
                'country'      => 'سورية',
                'created_date' => '2019-05-20',
                'is_active'    => true,
            ],
            [
                'center_id'    => 1,
                'name'         => 'الشركة العراقية للنقل',
                'manager_name' => 'محمد العراقي',
                'phone'        => '0118889999',
                'manager'      => 'مدير عام',
                'is_government'=> true,
                'country'      => 'عراقية',
                'created_date' => '2021-03-10',
                'is_active'    => true,
            ],
            [
                'center_id'    => 2,
                'name'         => 'شركة حلب للنقل',
                'manager_name' => 'يوسف الحلبي',
                'phone'        => '0214445555',
                'manager'      => 'قسم النقل',
                'is_government'=> false,
                'country'      => 'سورية',
                'created_date' => '2018-11-30',
                'is_active'    => true,
            ],
            [
                'center_id'    => 3,
                'name'         => 'شركة الفرات',
                'manager_name' => 'خالد الديري',
                'phone'        => '0316667777',
                'manager'      => 'مدير العمليات',
                'is_government'=> false,
                'country'      => 'سورية',
                'created_date' => '2020-07-22',
                'is_active'    => true,
            ],
        ]);
    }
}
