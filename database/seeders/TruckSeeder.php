<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruckSeeder extends Seeder
{
    public function run(): void
    {
        // الشاحنات الأساسية
        DB::table('trucks')->insert([
            [
                'center_id'        => 1,
                'plate_number'     => 'DAM 1234',
                'plate_governorate'=> 'دمشق',
                'vin'              => '1HGCM82633A123456',
                'category'         => 'شاحنة ثقيلة',
                'type_id'          => 3,
                'type'             => 'سورية',
                'color_id'         => 3,
                'nation'           => 'سورية',
                'owner_name'       => 'أحمد محمد',
                'company_id'       => 1,
                'maker_id'         => 1,
                'manufacture_year' => 2020,
                'model'            => 'Actros',
                'license_expiry'   => '2024-12-31',
                'is_active'        => true,
                'created_by'       => 1,
            ],
            [
                'center_id'        => 1,
                'plate_number'     => 'DAM 5678',
                'plate_governorate'=> 'دمشق',
                'vin'              => '2FMDK4KC5ABA78901',
                'category'         => 'شاحنة خفيفة',
                'type_id'          => 1,
                'type'             => 'سورية',
                'color_id'         => 1,
                'nation'           => 'سورية',
                'owner_name'       => 'شركة النقل الوطني',
                'company_id'       => 1,
                'maker_id'         => 3,
                'manufacture_year' => 2019,
                'model'            => 'R500',
                'license_expiry'   => '2024-06-30',
                'is_active'        => true,
                'created_by'       => 1,
            ],
            [
                'center_id'        => 1,
                'plate_number'     => 'ALE 9012',
                'plate_governorate'=> 'حلب',
                'vin'              => '3VWCM7AT7CM456789',
                'category'         => 'شاحنة متوسطة',
                'type_id'          => 2,
                'type'             => 'سورية',
                'color_id'         => 2,
                'nation'           => 'سورية',
                'owner_name'       => 'علي حسن',
                'company_id'       => 4,
                'maker_id'         => 2,
                'manufacture_year' => 2021,
                'model'            => 'TGX',
                'license_expiry'   => '2025-03-15',
                'is_active'        => true,
                'created_by'       => 1,
            ],
            [
                'center_id'        => 2,
                'plate_number'     => 'HOM 3456',
                'plate_governorate'=> 'حمص',
                'vin'              => '5YJSA1CN7DFP12345',
                'category'         => 'شاحنة ثقيلة',
                'type_id'          => 4,
                'type'             => 'سورية',
                'color_id'         => 7,
                'nation'           => 'سورية',
                'owner_name'       => 'شركة الفرات',
                'company_id'       => 5,
                'maker_id'         => 4,
                'manufacture_year' => 2018,
                'model'            => 'FH16',
                'license_expiry'   => '2024-08-20',
                'is_active'        => true,
                'created_by'       => 1,
            ],
            [
                'center_id'        => 1,
                'plate_number'     => 'LAT 7890',
                'plate_governorate'=> 'اللاذقية',
                'vin'              => '7SAYGAEE8PF123789',
                'category'         => 'شاحنة خفيفة',
                'type_id'          => 5,
                'type'             => 'عربية',
                'color_id'         => 4,
                'nation'           => 'أردنية',
                'owner_name'       => 'شركة الشرق الأوسط',
                'company_id'       => 2,
                'maker_id'         => 5,
                'manufacture_year' => 2022,
                'model'            => 'T480',
                'license_expiry'   => '2026-05-10',
                'is_active'        => true,
                'created_by'       => 1,
            ],
            [
                'center_id'        => 1,
                'plate_number'     => 'DAM 2468',
                'plate_governorate'=> 'دمشق',
                'vin'              => '8W1AJ0CB3MA654321',
                'category'         => 'شاحنة ثقيلة',
                'type_id'          => 3,
                'type'             => 'سورية',
                'color_id'         => 6,
                'nation'           => 'سورية',
                'owner_name'       => 'الشركة العراقية',
                'company_id'       => 3,
                'maker_id'         => 6,
                'manufacture_year' => 2017,
                'model'            => 'CT681',
                'license_expiry'   => '2023-12-31',
                'is_active'        => false,
                'created_by'       => 1,
            ],
        ]);

        // ---- بيانات توليد الشاحنات الإضافية ----
        $platePrefixes = [
            ['gov' => 'دمشق',     'code' => 'DAM'],
            ['gov' => 'حلب',      'code' => 'ALE'],
            ['gov' => 'حمص',      'code' => 'HOM'],
            ['gov' => 'اللاذقية', 'code' => 'LAT'],
            ['gov' => 'حماة',     'code' => 'HMA'],
            ['gov' => 'طرطوس',    'code' => 'TAR'],
            ['gov' => 'دير الزور','code' => 'DEZ'],
            ['gov' => 'الرقة',    'code' => 'RAQ'],
            ['gov' => 'السويداء', 'code' => 'SWE'],
            ['gov' => 'درعا',     'code' => 'DAR'],
        ];
        $truckCategories = ['شاحنة خفيفة','شاحنة متوسطة','شاحنة ثقيلة','قلابة','براد','صهريج'];
        $truckModels     = ['Actros','R500','FH16','TGX','T480','CT681','FMX','K440','XF','Stralis'];
        $truckNations    = ['سورية','لبنانية','أردنية'];

        $extraTrucks = [];
        for ($i = 0; $i < 120; $i++) {
            $region     = $platePrefixes[$i % count($platePrefixes)];
            $number     = 3000 + $i;
            $year       = 2012 + ($i % 13);
            $expiryYear = $i % 10 === 0 ? 2023 : 2024 + ($i % 5);
            $month      = str_pad(($i % 12) + 1, 2, '0', STR_PAD_LEFT);
            $day        = str_pad(($i % 27) + 1, 2, '0', STR_PAD_LEFT);

            $extraTrucks[] = [
                'center_id'        => ($i % 3) + 1,
                'plate_number'     => $region['code'] . ' ' . $number,
                'plate_governorate'=> $region['gov'],
                'vin'              => 'VIN' . str_pad((string)(10000000000000 + $i), 17, '0', STR_PAD_LEFT),
                'category'         => $truckCategories[$i % count($truckCategories)],
                'type_id'          => ($i % 5) + 1,
                'type'             => $truckNations[$i % count($truckNations)],
                'color_id'         => ($i % 8) + 1,
                'nation'           => $truckNations[$i % count($truckNations)],
                'owner_name'       => 'مالك ' . $region['gov'] . ' ' . $number,
                'company_id'       => ($i % 5) + 1,
                'maker_id'         => ($i % 8) + 1,
                'manufacture_year' => $year,
                'model'            => $truckModels[$i % count($truckModels)],
                'license_expiry'   => "{$expiryYear}-{$month}-{$day}",
                'is_active'        => $i % 12 !== 0,
                'created_by'       => 1,
            ];
        }

        foreach (array_chunk($extraTrucks, 50) as $chunk) {
            DB::table('trucks')->insert($chunk);
        }
    }
}
