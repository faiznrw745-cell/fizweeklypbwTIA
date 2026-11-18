<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswas = [
            [
                'Nama' => 'Fizi',
                'NIM' => 1234567890,
                'Prodi' => 'Teknik Informatika',
                'email' => 'fizi@example.com',
                'NoHP' => '08123456789',
                'Foto' => 'images/fiz.jpg',
            ],
            [
                'Nama' => 'Ihsan',
                'NIM' => 1234555890,
                'Prodi' => 'Teknik Informatika',
                'email' => 'ihsan@example.com',
                'NoHP' => '08123456780',
                'Foto' => 'images/ihsan.jpg',
            ],
        ];

         
    }
}
