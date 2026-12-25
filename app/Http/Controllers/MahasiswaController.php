<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Throwable;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $datas = Mahasiswa::when($search, function ($query) use ($search) {
            $query->where('NIM', 'like', "%$search%")
                ->orWhere('NoHP', 'like', "%$search%")
                ->orWhere('prodi', 'like', "%$search%")
                ->orWhere('Nama', 'like', "%$search%");
        })->latest()->paginate(10)->withQueryString();

        return view('mahasiswa', compact('datas', 'search'));
    }

    public function tambahmahasiswa(): View
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['bail', 'required', 'digits_between:1,19', 'numeric', 'max:9223372036854775807', 'unique:mahasiswas,NIM'],
            'prodi' => ['required', 'string', 'max:255'],
            'nohp' => ['bail', 'required', 'string', 'max:255', 'unique:mahasiswas,NoHP'],
            'email' => ['bail', 'required', 'email', 'max:255', 'unique:mahasiswas,email'],
            'foto' => ['required', 'image'],
        ]);

        $photoPath = $this->storePhoto($validated['foto']);

        try {
            Mahasiswa::create([
                'Nama' => $validated['name'],
                'NIM' => $validated['nim'],
                'Prodi' => $validated['prodi'],
                'NoHP' => $validated['nohp'],
                'email' => $validated['email'],
                'Foto' => $photoPath,
            ]);
        } catch (Throwable $exception) {
            File::delete(public_path($photoPath));

            throw $exception;
        }

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Di Tambahkan');
    }

    public function getmahasiswa(string $id): View
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    public function editmahasiswa(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'foto' => ['nullable', 'image'],
        ]);
        $input = $request->only(['Nama', 'NIM', 'Prodi', 'NoHP', 'email']);
        $photo = $validated['foto'] ?? null;
        $photoPath = $photo === null ? null : $this->storePhoto($photo);

        if ($photoPath !== null) {
            $input['Foto'] = $photoPath;
        }

        try {
            $previousPhotoPath = DB::transaction(function () use ($id, $input): string {
                $data = Mahasiswa::query()->lockForUpdate()->findOrFail($id);
                $previousPhotoPath = $data->Foto;
                $data->update($input);

                return $previousPhotoPath;
            });
        } catch (Throwable $exception) {
            if ($photoPath !== null) {
                File::delete(public_path($photoPath));
            }

            throw $exception;
        }

        if ($photoPath !== null
            && preg_match('~\Aimages/[A-Za-z0-9]{40}\.[a-z0-9]+\z~', $previousPhotoPath)
            && ! Mahasiswa::query()->where('Foto', $previousPhotoPath)->exists()) {
            File::delete(public_path($previousPhotoPath));
        }

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Diupdate');
    }

    private function storePhoto(UploadedFile $photo): string
    {
        $filename = $photo->hashName();
        $photo->move(public_path('images'), $filename);

        return 'images/'.$filename;
    }

    public function deletedata(string $id): RedirectResponse
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Dihapus');
    }
}
