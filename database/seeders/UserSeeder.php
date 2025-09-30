<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@spp.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
        ]);

        // 2. Buat Murid-murid
        $muridList = [
            'Muhammad Ziyad Hasan',
            'Muhammad Alfiansah',
            'Rasyid Anwar Arief',
            'Syamil Hamasah',
            'Rahmatullah Yusuf Ihsan',
            'Aflah Fadhilillah',
            "Mush'ab Arrantisi",
            'Alvito Syarman Siregar',
            'Ibnu Hanif Maulana',
            'Muhammad Muzaffar Abdusallam',
            'Mahmued Abdur Razaq',
            'Mahesa Vatian',
            'Muhammad Nashir Amrullah',
            'Muhammad Ridho',
            'Muhammad Ardan Sundawa',
            'Ashraf El-Hafieza Rusmana',
            'Hudzaifah Ali Miftah',
            'Okte Pusta Riansyah',
            'Muhammad Hammam Riziq',
            'Farhan Fauzi',
            'Muhammad Fatihah Zahid',
        ];

        $kelasList = ['XI RPL', 'X RPL', 'IX IT'];

        foreach ($muridList as $index => $nama) {
            // Generate email dari nama
            $email = strtolower(str_replace(' ', '.', $nama)) . '@spp.com';
            
            // Buat user untuk murid
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'murid',
                'no_hp' => '08' . rand(1000000000, 9999999999),
            ]);

            // Buat data student
            Student::create([
                'user_id' => $user->id,
                'nis' => '2024' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'nama_lengkap' => $nama,
                'kelas' => $kelasList[array_rand($kelasList)],
                'no_hp' => $user->no_hp,
                'alamat' => 'Alamat ' . $nama,
                'status' => 'active'
            ]);

            $this->command->info("Created murid: {$nama}");
        }

        $this->command->info('Admin created: admin@spp.com / password123');
        $this->command->info('Total murid created: ' . count($muridList));
    }
}