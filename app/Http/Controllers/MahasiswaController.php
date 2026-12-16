<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(): View
    {
        $datas = Mahasiswa::all();

        return view('mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        Mahasiswa::create($request->all());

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
        $data = Mahasiswa::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Diupdate');
    }

    public function deletedata(string $id): RedirectResponse
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Dihapus');
    }
}
