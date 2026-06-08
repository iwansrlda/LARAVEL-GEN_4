<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
        public function index()
    {
        $nama = "Riswan";
        $jurusan = "Pengembangan Perangkat Lunak (PPL)";

        return view('p3.mahasiswa', [
            'nama' => $nama,
            'jurusan' => $jurusan
        ]);
    }
}
