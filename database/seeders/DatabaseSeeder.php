<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaketLayanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kinclong.id'],
            [
                'name' => 'Petugas Kinclong',
                'role' => 'admin',
                'password' => Hash::make('Kinclong123'),
            ]
        );

        $pakets = [
            ['nama_paket' => 'Cuci Steam Biasa', 'harga_motor' => 15000, 'harga_mobil' => 35000],
            ['nama_paket' => 'Cuci Salju (Snow Wash)', 'harga_motor' => 20000, 'harga_mobil' => 50000],
            ['nama_paket' => 'Cuci Komplit + Wax', 'harga_motor' => 30000, 'harga_mobil' => 75000],
        ];

        foreach ($pakets as $paket) {
            PaketLayanan::firstOrCreate(['nama_paket' => $paket['nama_paket']], $paket);
        }
    }
}