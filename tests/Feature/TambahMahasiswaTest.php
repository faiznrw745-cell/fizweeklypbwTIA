<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TambahMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_be_added_with_an_uploaded_photo(): void
    {
        $publicFiles = Storage::fake('public');
        $this->app->usePublicPath($publicFiles->path(''));

        $insertUrl = route('insertmahasiswa');
        $photo = UploadedFile::fake()->image('rani.jpg');
        $photoPath = 'images/'.$photo->hashName();

        $this->get(route('tambahmahasiswa'))
            ->assertOk()
            ->assertSee('action="'.$insertUrl.'" method="POST" enctype="multipart/form-data"', false)
            ->assertSee('name="name"', false)
            ->assertSee('type="file" accept="image/*" name="foto"', false);

        $this->post($insertUrl, [
            'name' => 'Rani Putri',
            'nim' => '013242520019',
            'prodi' => 'Teknologi Informasi',
            'nohp' => '081234567890',
            'email' => 'rani@example.com',
            'foto' => $photo,
        ])->assertSessionHasNoErrors()
            ->assertRedirectToRoute('mahasiswa');

        $this->assertDatabaseHas('mahasiswas', [
            'Nama' => 'Rani Putri',
            'NIM' => 13242520019,
            'Prodi' => 'Teknologi Informasi',
            'NoHP' => '081234567890',
            'email' => 'rani@example.com',
            'Foto' => $photoPath,
        ]);
        $publicFiles->assertExists($photoPath);

        $this->get(route('mahasiswa'))
            ->assertOk()
            ->assertSee('src="'.asset($photoPath).'"', false);
    }
}
