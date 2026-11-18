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
                'Nama' => 'Faza',
                'NIM' => 1234567890,
                'Prodi' => 'Teknik Informatika',
                'email' => 'faza@example.com',
                'NoHP' => '08123456789',
                'Foto' => 'images/faza.jpg',
            ],
            [
                'Nama' => 'Isan',
                'NIM' => 1234555890,
                'Prodi' => 'Teknik Informatika',
                'email' => 'isan@example.com',
                'NoHP' => '08123456780',
                'Foto' => 'images/isan.jpg',
            ],
        ];

        foreach ($mahasiswas as $mahasiswa) {
            Mahasiswa::query()->updateOrCreate(
                ['NIM' => $mahasiswa['NIM']],
                $mahasiswa,
            );
        }
    }
}
