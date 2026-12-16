<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TambahMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_be_added_using_the_name_field(): void
    {
        $insertUrl = route('insertmahasiswa');

        $this->get(route('tambahmahasiswa'))
            ->assertOk()
            ->assertSee('action="'.$insertUrl.'" method="POST"', false)
            ->assertSee('name="name"', false);

        $this->post($insertUrl, [
            'name' => 'Rani Putri',
            'nim' => '13242520019',
            'prodi' => 'Teknologi Informasi',
            'nohp' => '081234567890',
            'email' => 'rani@example.com',
            'foto' => 'images/rani.jpg',
        ])->assertRedirectToRoute('mahasiswa');

        $this->assertDatabaseHas('mahasiswas', [
            'Nama' => 'Rani Putri',
            'NIM' => 13242520019,
            'NoHP' => '081234567890',
        ]);
    }
}
