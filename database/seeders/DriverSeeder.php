<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        // السائقون الأساسيون الخمسة
        DB::table('drivers')->insert([
            [
                'center_id'          => 1,
                'proof_type'         => 'هوية',
                'proof_num'          => '123456789',
                'first_name'         => 'أحمد',
                'last_name'          => 'محمد',
                'father_name'        => 'علي',
                'mother_name'        => 'فاطمة',
                'birth_date'         => '1985-05-15',
                'birth_place'        => 'دمشق',
                'gender'             => 'M',
                'nationality'        => 'سوري',
                'phone'              => '0933111222',
                'address_governorate'=> 'دمشق',
                'address_city'       => 'دمشق',
                'address_district'   => 'المزة',
                'identity_expiry'    => '2026-12-31',
                'is_active'          => true,
                'created_by'         => 1,
            ],
            [
                'center_id'          => 1,
                'proof_type'         => 'جواز سفر',
                'proof_num'          => 'AB123456',
                'first_name'         => 'محمد',
                'last_name'          => 'خالد',
                'father_name'        => 'سعيد',
                'mother_name'        => 'مريم',
                'birth_date'         => '1990-08-22',
                'birth_place'        => 'حلب',
                'gender'             => 'M',
                'nationality'        => 'سوري',
                'phone'              => '0944222333',
                'address_governorate'=> 'ريف دمشق',
                'address_city'       => 'داريا',
                'address_district'   => 'المركز',
                'identity_expiry'    => '2025-06-30',
                'is_active'          => true,
                'created_by'         => 1,
            ],
            [
                'center_id'          => 2,
                'proof_type'         => 'هوية',
                'proof_num'          => '987654321',
                'first_name'         => 'علي',
                'last_name'          => 'حسن',
                'father_name'        => 'محمود',
                'mother_name'        => 'سعاد',
                'birth_date'         => '1988-03-10',
                'birth_place'        => 'حمص',
                'gender'             => 'M',
                'nationality'        => 'سوري',
                'phone'              => '0955333444',
                'address_governorate'=> 'حلب',
                'address_city'       => 'حلب',
                'address_district'   => 'الصاخور',
                'identity_expiry'    => '2027-03-15',
                'is_active'          => true,
                'created_by'         => 1,
            ],
            [
                'center_id'          => 1,
                'proof_type'         => 'هوية',
                'proof_num'          => '456789123',
                'first_name'         => 'حسام',
                'last_name'          => 'علي',
                'father_name'        => 'ناصر',
                'mother_name'        => 'هدى',
                'birth_date'         => '1992-11-05',
                'birth_place'        => 'اللاذقية',
                'gender'             => 'M',
                'nationality'        => 'سوري',
                'phone'              => '0966444555',
                'address_governorate'=> 'دمشق',
                'address_city'       => 'دمشق',
                'address_district'   => 'كفر سوسة',
                'identity_expiry'    => '2026-08-20',
                'is_active'          => true,
                'created_by'         => 1,
            ],
            [
                'center_id'          => 3,
                'proof_type'         => 'جواز سفر',
                'proof_num'          => 'CD789012',
                'first_name'         => 'سامر',
                'last_name'          => 'ناصر',
                'father_name'        => 'فادي',
                'mother_name'        => 'لمياء',
                'birth_date'         => '1987-12-18',
                'birth_place'        => 'دير الزور',
                'gender'             => 'M',
                'nationality'        => 'سوري',
                'phone'              => '0977555666',
                'address_governorate'=> 'حمص',
                'address_city'       => 'حمص',
                'address_district'   => 'الوعر',
                'identity_expiry'    => '2025-12-31',
                'is_active'          => true,
                'created_by'         => 1,
            ],
        ]);

        // ---- بيانات توليد السائقين الإضافيين ----
        $firstNames  = ['محمود','علي','حسن','سعيد','مصطفى','عمر','ياسر','رامي','فارس','جابر','باسل','هيثم','زياد','وسام','خالد','أيمن','مروان','نبيل','جمال','رائد'];
        $lastNames   = ['حسن','خالد','علي','محمد','حمود','السالم','اليوسف','الحموي','الحلبي','الدمشقي','النجار','العودة','القاسم','العلي','التركي','الجعفري','الرمضان','الشيخ','العباس','الشامي'];
        $fatherNames = ['محمد','علي','سعيد','نادر','حسين','مصطفى','عبدالله','مازن','نزار','رائد'];
        $motherNames = ['فاطمة','مريم','هبة','سلوى','رنا','هدى','نجلاء','حنان','سعاد','أميرة'];
        $governorates= ['دمشق','حلب','حمص','اللاذقية','حماة','طرطوس','دير الزور','الرقة','السويداء','درعا'];
        $districts   = ['المزة','المالكي','الميدان','الشيخ ضاهر','الأشرفية','السبيل','الكرامة','السبينة','باب توما','المروج'];

        $extraDrivers = [];
        for ($i = 0; $i < 80; $i++) {
            $centerId   = ($i % 3) + 1;
            $firstName  = $firstNames[$i % count($firstNames)];
            $lastName   = $lastNames[($i * 3) % count($lastNames)];
            $governorate= $governorates[$i % count($governorates)];
            $district   = $districts[$i % count($districts)];
            $birthYear  = 1975 + ($i % 20);
            $expiryYear = 2025 + ($i % 4);
            $month      = str_pad(($i % 9) + 1, 2, '0', STR_PAD_LEFT);

            $extraDrivers[] = [
                'center_id'          => $centerId,
                'proof_type'         => $i % 2 === 0 ? 'هوية' : 'جواز سفر',
                'proof_num'          => 'DRV' . (100000 + $i),
                'first_name'         => $firstName,
                'last_name'          => $lastName,
                'father_name'        => $fatherNames[$i % count($fatherNames)],
                'mother_name'        => $motherNames[$i % count($motherNames)],
                'birth_date'         => "{$birthYear}-{$month}-15",
                'birth_place'        => $governorate,
                'gender'             => 'M',
                'nationality'        => 'سوري',
                'phone'              => '09' . str_pad((string)(10000000 + $i), 8, '0', STR_PAD_LEFT),
                'address_governorate'=> $governorate,
                'address_city'       => $governorate,
                'address_district'   => $district,
                'identity_expiry'    => "{$expiryYear}-12-31",
                'is_active'          => $i % 15 !== 0,
                'created_by'         => 1,
            ];
        }

        // Insert in chunks to avoid query size limits
        foreach (array_chunk($extraDrivers, 50) as $chunk) {
            DB::table('drivers')->insert($chunk);
        }
    }
}
