<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Database\Seeders\MahasiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

        $this->get($editUrl.'?Nama=Nama+Lain')
            ->assertOk()
            ->assertSee('Edit Data Mahasiswa')
            ->assertSee('name="Nama" required value="Isan"', false)
            ->assertSee($updatePath.'" method="POST" enctype="multipart/form-data"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('type="file" accept="image/*" name="foto"', false);

        $data = $mahasiswa->only(['Nama', 'NIM', 'Prodi', 'email', 'NoHP']);
        $data['Nama'] = 'Isan Pratama';

        $this->post($updatePath, ['_method' => 'PUT', ...$data])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('mahasiswa');

        $this->assertDatabaseHas('mahasiswas', ['id' => $mahasiswa->id, 'Foto' => $mahasiswa->Foto, ...$data]);
        $this->assertDatabaseCount('mahasiswas', 2);
    }

    public function test_mahasiswa_photo_can_be_replaced_with_an_uploaded_image(): void
    {
        $publicFiles = Storage::fake('public');
        $this->app->usePublicPath($publicFiles->path(''));
        $this->seed(MahasiswaSeeder::class);
        $mahasiswa = Mahasiswa::query()->where('email', 'isan@example.com')->firstOrFail();
        $oldPhotoPath = 'images/'.Str::random(40).'.jpg';
        $publicFiles->put($oldPhotoPath, 'Foto lama');
        $mahasiswa->update(['Foto' => $oldPhotoPath]);

        $newPhoto = UploadedFile::fake()->image('isan-baru.jpg');
        $newPhotoPath = 'images/'.$newPhoto->hashName();
        $updateUrl = route('editmahasiswa', $mahasiswa);

        $this->post($updateUrl, ['_method' => 'PUT', 'foto' => $newPhoto])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('mahasiswa');

        $this->assertDatabaseHas('mahasiswas', ['id' => $mahasiswa->id, 'Foto' => $newPhotoPath]);
        $publicFiles->assertExists($newPhotoPath);
        $publicFiles->assertMissing($oldPhotoPath);

        $this->get(route('mahasiswa'))
            ->assertOk()
            ->assertSee('src="'.asset($newPhotoPath).'"', false);
    }
}
