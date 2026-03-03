<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // الحالات الأساسية
            LoadStateSeeder::class,
            TicketStateSeeder::class,
            QueueStateSeeder::class,
            QueueStyleSeeder::class,
            ViolationStateSeeder::class,

            // الأدوار والصلاحيات
            RoleSeeder::class,
            PermissionSeeder::class,
            PermissionRoleSeeder::class,

            // البيانات الجغرافية والتنظيمية
            CenterSeeder::class,
            UserSeeder::class,
            RoleUserSeeder::class,

            // تصنيفات المركبات
            TruckTypeSeeder::class,
            ColorSeeder::class,
            TruckMakerSeeder::class,

            // أنواع التذاكر
            TicketTypeSeeder::class,

            // الشركات والسائقين والشاحنات
            CompanySeeder::class,
            DriverSeeder::class,
            TruckSeeder::class,

            // التذاكر والدور
            RegistrationTicketSeeder::class,
            QueueSeeder::class,

            // المخالفات
            ViolationTypeSeeder::class,
            ViolationSeeder::class,

            // المراقبة
            MonitoringPointSeeder::class,
            PointCheckSeeder::class,

            // المالية
            FinancialAccountSeeder::class,
            FinancialTransactionSeeder::class,

            // جهات التعامل والبضائع
            DestinationSeeder::class,
            GoodsTypeSeeder::class,

            // الأحمال والتذاكر
            LoadSeeder::class,
            LoadingTicketSeeder::class,
            PassTicketSeeder::class,
            WorkingTicketSeeder::class
        ]);
    }
}
