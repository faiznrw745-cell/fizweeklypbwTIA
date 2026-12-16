<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Database\Seeders\MahasiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_be_edited_from_the_list(): void
    {
        $this->seed(MahasiswaSeeder::class);
        $mahasiswa = Mahasiswa::query()->where('email', 'isan@example.com')->firstOrFail();
        $editUrl = route('tampildata', $mahasiswa);
        $updatePath = route('editmahasiswa', $mahasiswa, false);

        $this->get(route('datamahasiswa'))
            ->assertOk()
            ->assertSee('href="'.$editUrl.'"', false);

        $this->get($editUrl)
            ->assertOk()
            ->assertSee('Edit Data Mahasiswa')
            ->assertSee('name="Nama" required value="Isan"', false)
            ->assertSee($updatePath.'" method="POST"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $data = $mahasiswa->only(['Nama', 'NIM', 'Prodi', 'email', 'NoHP', 'Foto']);
        $data['Nama'] = 'Isan Pratama';

        $this->post($updatePath, ['_method' => 'PUT', ...$data])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('mahasiswa');

        $this->assertDatabaseHas('mahasiswas', ['id' => $mahasiswa->id, ...$data]);
        $this->assertDatabaseCount('mahasiswas', 2);
    }
}
