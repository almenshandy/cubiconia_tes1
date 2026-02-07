<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Admin
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'nip' => 'PEG-001',
            'position' => 'Kepala Bagian IT',
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Jendral Sudirman No. 1, Jakarta Pusat',
        ]);

        // Dumy Pegawai 1
        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nip' => 'PEG-002',
            'position' => 'Staff Administrasi',
            'role' => 'employee',
            'phone' => '081298765432',
            'address' => 'Jl. Kebon Jeruk No. 15, Jakarta Barat',
        ]);

        // Dumy Pegawai 2
        User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'nip' => 'PEG-003',
            'position' => 'Staff Keuangan',
            'role' => 'employee',
            'phone' => '081345678901',
            'address' => 'Jl. Melawai Raya No. 10, Jakarta Selatan',
        ]);

        // Dumy Pegawai 3
        User::factory()->create([
            'name' => 'Rudi Hermawan',
            'email' => 'rudi@example.com',
            'nip' => 'PEG-004',
            'position' => 'Marketing Executive',
            'role' => 'employee',
            'phone' => '081123456789',
            'address' => 'Jl. Gajah Mada No. 5, Jakarta Pusat',
        ]);
        
        // Random Factory for bulk data (Indonesian locale handles names)
        User::factory(5)->create();

        $this->call([
            HolidaySeeder::class,
            SettingSeeder::class,
            AttendanceSeeder::class,
        ]);
    }
}
