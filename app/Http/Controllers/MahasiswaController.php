<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public static function index(): View
    {
        $datas = Mahasiswa::all();

        return view('mahasiswa', compact('datas'));
    }
}
