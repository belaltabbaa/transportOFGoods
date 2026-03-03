<?php

namespace Database\Seeders\Lookups;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruckMakersSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            ['name' => 'Mercedes-Benz'],
            ['name' => 'Volvo'],
            ['name' => 'Scania'],
            ['name' => 'MAN'],
            ['name' => 'DAF'],
            ['name' => 'Iveco'],
            ['name' => 'Renault Trucks'],
            ['name' => 'Isuzu'],
            ['name' => 'Hino'],
            ['name' => 'Kamaz'],
        ];

        $payload = array_map(fn ($r) => [
            'name' => $r['name'],
            'created_at' => $now,
        ], $rows);

        DB::table('truck_makers')->upsert(
            $payload,
            ['name'],
            [] // لا يوجد حقول للتحديث غير الاسم نفسه
        );
    }
}