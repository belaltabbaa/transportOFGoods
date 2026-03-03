<?php

namespace Database\Seeders\Lookups;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruckTypesSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $types = [
            'براد',
            'سطحة',
            'شاحنة',
            'صهريج',
            'لودر',
            'حاملة سيارات',
            'غنامية',
            'قلاب',
            'حوايا',
        ];

        $payload = array_map(fn ($name) => [
            'name' => $name,
            'description' => null,
            'created_at' => $now,
        ], $types);

        // بما أن name unique بالمigration تبعك => upsert على name
        DB::table('truck_types')->upsert(
            $payload,
            ['name'],          // uniqueBy
            ['description']    // update columns (إذا بدك تضيف وصف لاحقاً)
        );
    }
}