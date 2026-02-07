<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Holiday;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holidays = [
            ['name' => 'Tahun Baru Masehi', 'date' => '2026-01-01'],
            ['name' => 'Isra Mi\'raj Nabi Muhammad SAW', 'date' => '2026-01-27'],
            ['name' => 'Tahun Baru Imlek', 'date' => '2026-02-17'],
            ['name' => 'Hari Suci Nyepi', 'date' => '2026-03-19'],
            ['name' => 'Wafat Isa Al Masih', 'date' => '2026-04-03'],
            ['name' => 'Hari Raya Idul Fitri 1447 H', 'date' => '2026-03-20'], // Estimasi
            ['name' => 'Cuti Bersama Idul Fitri', 'date' => '2026-03-23'], // Estimasi
            ['name' => 'Hari Buruh Internasional', 'date' => '2026-05-01'],
            ['name' => 'Kenaikan Isa Al Masih', 'date' => '2026-05-14'],
            ['name' => 'Hari Raya Waisak', 'date' => '2026-05-31'],
            ['name' => 'Hari Lahir Pancasila', 'date' => '2026-06-01'],
            ['name' => 'Hari Raya Idul Adha 1447 H', 'date' => '2026-05-27'], // Estimasi
            ['name' => 'Tahun Baru Islam 1448 H', 'date' => '2026-06-16'], // Estimasi
            ['name' => 'Hari Kemerdekaan RI', 'date' => '2026-08-17'],
            ['name' => 'Maulid Nabi Muhammad SAW', 'date' => '2026-08-25'], // Estimasi
            ['name' => 'Hari Raya Natal', 'date' => '2026-12-25'],
        ];

        foreach ($holidays as $holiday) {
            Holiday::create($holiday);
        }
    }
}
