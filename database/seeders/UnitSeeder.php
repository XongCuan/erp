<?php

namespace Database\Seeders;

use Domains\Unit\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            'cái',
            'bộ',
            'metter',
            'chai',
            'gói',
            'kilogram',
            'gram',
            'lít',
            'milit',
            'cuộn',
            'tấm',
            'Feed',
            'Bản',
            'ngày',
            'sợi',
            'cặp',
            'ống',
        ];

        foreach ($defaults as $name) {
            Unit::firstOrCreate(['name' => $name]);
        }
    }
}


