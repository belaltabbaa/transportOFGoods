<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('colors')->insert([
            ['name' => 'أبيض', 'code' => '#FFFFFF'],
            ['name' => 'أسود', 'code' => '#000000'],
            ['name' => 'أزرق', 'code' => '#0000FF'],
            ['name' => 'أحمر', 'code' => '#FF0000'],
            ['name' => 'أصفر', 'code' => '#FFFF00'],
            ['name' => 'أخضر', 'code' => '#00FF00'],
            ['name' => 'فضي',  'code' => '#C0C0C0'],
            ['name' => 'رمادي','code' => '#808080'],
        ]);
    }
}
