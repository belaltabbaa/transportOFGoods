<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // مهم: تنظيف كاش صلاحيات Spatie قبل/بعد
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = 'web';

        /**
         * ✅ كل الـ permissions (Naming ثابت)
         */
        $permissions = [
            // Centers
            'centers.view',
            'centers.manage',

            // Users (center staff)
            'users.view',
            'users.create',
            'users.update',
            'users.suspend',

            // Companies / Groups
            'companies.view',
            'companies.create',
            'companies.update',
            'companies.delete',
            'companies.cancel.request',
            'companies.cancel.approve',

            // Trucks / Drivers / Parties / Dictionaries
            'trucks.view',
            'trucks.create',
            'trucks.update',
            'trucks.delete',
            'trucks.override.license_expiry',

            'drivers.view',
            'drivers.create',
            'drivers.update',
            'drivers.delete',
            'drivers.lookup.code',

            'parties.view',
            'parties.create',
            'parties.update',
            'parties.delete',

            'goods.view',

            // Loads
            'loads.view',
            'loads.create',
            'loads.update',
            'loads.cancel',
            'loads.complete',
            'loads.pause',

            // Tickets - Registration
            'tickets.registration.issue',
            'tickets.registration.cancel',
            'tickets.registration.override.requirements',

            // Queue
            'queue.view',
            'queue.manage',
            'queue.scratch',
            'queue.ban',

            // Dispatch + Loading/Passing tickets
            'dispatch.view',
            'tickets.loading.issue',
            'tickets.passing.issue',

            // Sleep / Work / Third-country
            'tickets.sleep.issue',
            'tickets.work.issue',
            'tickets.third_country.issue',
            'tickets.third_country.approve',

            // Violations + dictionaries
            'violations.view',
            'violations.create',
            'violations.settle',
            'violation_types.manage',
            'violation_states.manage',

            // Finance + reports
            'finance.accounts.view',
            'finance.accounts.manage',
            'finance.transactions.view',
            'finance.transactions.create',
            'finance.refunds.create',
            'finance.receipts.print',
            'reports.center.view',

            // Logs
            'logs.view',
        ];

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, $guard);
        }

        /**
         * ✅ Roles
         */
        $roles = [
            'super_admin',
            'center_admin',
            'officer',
            'inspector',
            'finance',
        ];

        foreach ($roles as $roleName) {
            Role::findOrCreate($roleName, $guard);
        }

        /**
         * ✅ توزيع الصلاحيات لكل Role
         *
         * - super_admin: كل شي (بما فيه logs.view)
         * - center_admin: إدارة المركز + صلاحيات خاصة (refund/scratch/ban/approve cancel)
         * - officer: تشغيل (إدخال + قطع)
         * - inspector: قراءة + مخالفات
         * - finance: مالية + تقارير + refunds حسب السيناريو
         */
        $rolePermissions = [
            'super_admin' => $permissions, // كل الصلاحيات

            'center_admin' => [
                // Users inside center
                'users.view',
                'users.create',
                'users.update',
                'users.suspend',

                // Companies
                'companies.view',
                'companies.create',
                'companies.update',
                'companies.delete',
                'companies.cancel.approve',

                // Trucks / Drivers / Parties / Goods
                'trucks.view',
                'trucks.create',
                'trucks.update',
                'trucks.delete',
                'drivers.view',
                'drivers.create',
                'drivers.update',
                'drivers.delete',
                'drivers.lookup.code',
                'parties.view',
                'parties.create',
                'parties.update',
                'parties.delete',
                'goods.view',

                // Loads
                'loads.view',
                'loads.create',
                'loads.update',
                'loads.cancel',
                'loads.complete',
                'loads.pause',

                // Tickets + Queue + Dispatch
                'tickets.registration.issue',
                'tickets.registration.cancel',
                'tickets.registration.override.requirements',

                'queue.view',
                'queue.manage',
                'queue.scratch',
                'queue.ban',

                'dispatch.view',
                'tickets.loading.issue',
                'tickets.passing.issue',

                'tickets.sleep.issue',
                'tickets.work.issue',
                'tickets.third_country.issue',
                'tickets.third_country.approve',

                // Violations view
                'violations.view',

                // Finance (حسب السيناريو: المدير يرجع قيمة التذاكر)
                'finance.refunds.create',
                'reports.center.view',
            ],

            'officer' => [
                // Companies (إنشاء/تعديل حسب التفويض)
                'companies.view',
                'companies.create',
                'companies.update',
                'companies.cancel.request',

                // Trucks / Drivers / Parties / Goods
                'trucks.view',
                'trucks.create',
                'trucks.update',
                'drivers.view',
                'drivers.create',
                'drivers.update',
                'drivers.lookup.code',
                'parties.view',
                'parties.create',
                'parties.update',
                'goods.view',

                // Loads
                'loads.view',
                'loads.create',
                'loads.update',
                'loads.cancel',
                'loads.complete',
                'loads.pause',

                // Tickets + Queue + Dispatch
                'tickets.registration.issue',
                'tickets.registration.cancel',

                'queue.view',

                'dispatch.view',
                'tickets.loading.issue',
                'tickets.passing.issue',

                // Work ticket (خارج المكتب) إذا هذا ضمن مهامه
                'tickets.work.issue',

                // Violations view فقط
                'violations.view',
            ],

            'inspector' => [
                // Read truck/driver/tickets info
                'trucks.view',
                'drivers.view',
                'queue.view',
                'dispatch.view',
                'violations.view',

                // Create/settle violations حسب السياسة
                'violations.create',
                // إذا التسوية مسموحة عند النقطة:
                'violations.settle',
            ],

            'finance' => [
                'finance.accounts.view',
                'finance.transactions.view',
                'finance.transactions.create',
                'finance.receipts.print',
                'reports.center.view',

                // حسب السيناريو: رجوع قيمة التذاكر للمدير أو المالي
                'finance.refunds.create',
            ],
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            /** @var Role $role */
            $role = Role::findByName($roleName, $guard);
            $role->syncPermissions($perms);
        }

        // super_admin فقط يشوف اللوغ (لو بدك حصراً)
        // إذا بدك تخلي super_admin وحده عنده logs.view وتمنعها عن غيره (حالياً ما عطيناها لغيره أصلاً)

        app(PermissionRegistrar::class)->forgetCachedPermissions();



        // Super Admin (center_id = null)
        $super = User::withoutEvents(function () {
            return User::firstOrCreate(
                ['username' => 'super'],
                [
                    'center_id' => null,
                    'password'  => 'Password123!', // hashed cast يشفّر تلقائيًا
                    'acc_name'  => 'Super Admin',
                    'is_active' => true,
                ]
            );
        });

        $super->syncRoles(['super_admin']);
    }
}
