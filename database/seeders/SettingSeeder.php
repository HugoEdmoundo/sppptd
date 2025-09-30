<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // Default settings
        $settings = [
            'spp_nominal' => '300000',
            'due_date' => '10',
            'payment_methods' => json_encode(['transfer', 'cash', 'e-wallet']),
            'school_name' => 'Sekolah Menengah Atas',
            'school_address' => 'Jl. Pendidikan No. 123',
            'school_phone' => '(021) 1234567',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        $this->command->info('Settings berhasil ditambahkan.');
    }
}