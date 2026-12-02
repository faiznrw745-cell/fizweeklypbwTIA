<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\View\View;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public static function index(): View
    {
        $datas = Mahasiswa::all();

        return view('mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa(): View
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
       
        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Ditambahkan');
    }
}
