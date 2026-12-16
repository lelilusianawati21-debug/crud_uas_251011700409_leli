<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Hotel',
                'password' => Hash::make('admin123'),
            ]
        );

        $samples = [
            [
                'id_kamar' => 'KMR-101',
                'gambar' => null,
                'tipe_kamar' => 'Standard Room',
                'harga_per_malam' => 350000,
                'fasilitas' => 'AC, Wi-Fi Gratis, Smart TV, Kamar Mandi Air Panas',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
            ],
            [
                'id_kamar' => 'KMR-201',
                'gambar' => null,
                'tipe_kamar' => 'Deluxe Room',
                'harga_per_malam' => 550000,
                'fasilitas' => 'AC, Wi-Fi Gratis, Smart TV, Balkon, Coffee Maker, Sarapan',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
            ],
            [
                'id_kamar' => 'KMR-301',
                'gambar' => null,
                'tipe_kamar' => 'Family Suite',
                'harga_per_malam' => 950000,
                'fasilitas' => '2 Kasur Queen, AC, Wi-Fi Gratis, Ruang Tamu, Kulkas Mini',
                'status' => 'Terisi',
                'kapasitas_orang' => 4,
            ],
        ];

        foreach ($samples as $item) {
            Kamar::updateOrCreate(['id_kamar' => $item['id_kamar']], $item);
        }
    }
}