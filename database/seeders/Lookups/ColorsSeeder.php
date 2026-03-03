<?php

namespace Database\Seeders\Lookups;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ColorsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            ['name' => 'أبيض', 'code' => '#FFFFFF'],
            ['name' => 'أسود', 'code' => '#000000'],
            ['name' => 'فضي', 'code' => '#C0C0C0'],
            ['name' => 'رمادي', 'code' => '#808080'],
            ['name' => 'أحمر', 'code' => '#FF0000'],
            ['name' => 'أزرق', 'code' => '#0000FF'],
            ['name' => 'أخضر', 'code' => '#008000'],
            ['name' => 'أصفر', 'code' => '#FFFF00'],
            ['name' => 'برتقالي', 'code' => '#FFA500'],
            ['name' => 'بني', 'code' => '#8B4513'],
            ['name' => 'بيج', 'code' => '#F5F5DC'],
            ['name' => 'ذهبي', 'code' => '#D4AF37'],
        ];

        // upsert على code لأنه unique
        $payload = array_map(fn ($r) => [
            'name' => $r['name'],
            'code' => $r['code'],
            'created_at' => $now,
        ], $rows);

        DB::table('colors')->upsert(
            $payload,
            ['code'],          // uniqueBy
            ['name']           // update columns
        );
    }
}