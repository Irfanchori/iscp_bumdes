<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\UnitUsaha;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        Admin::create([
            'nama_admin' => 'Sugi Muslimah',
            'username' => 'sugiadm',
            'password' => Hash::make('password123'), // Password: password123
            'email' => 'sugi@bumdes.com',
            'no_tlpn' => '081234567890'
        ]);

        Admin::create([
            'nama_admin' => 'Giyatno',
            'username' => 'giyatno',
            'password' => Hash::make('password123'),
            'email' => 'giyatno@bumdes.com',
            'no_tlpn' => '081298765432'
        ]);

        // 2. Buat Akun 7 Unit Usaha
        $units = [
            'Tebing Breksi',
            'Balkondes',
            'Simpan Pinjam',
            'Toko Desa',
            'Percetakan',
            'Minisoccer',
            'SPPG-MBG'
        ];

        foreach ($units as $index => $unit) {
            UnitUsaha::create([
                'nama_unit_usaha' => $unit,
                'alamat_unit_usaha' => 'Jl. Candi Ijo, Sambirejo, Prambanan, Sleman',
                'username' => strtolower(str_replace(' ', '', $unit)), // contoh: tebingbreksi
                'password' => Hash::make('password123'),
                'email' => strtolower(str_replace(' ', '', $unit)) . '@bumdes.com',
                'no_tlpn' => '08120000000' . ($index + 1)
            ]);
        }
    }
}