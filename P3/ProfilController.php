<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
     public function index()
    {
        $nama = "Riswan";
        $kelas = "PPL";

        return view('p3.profil', [
            'nama' => $nama,
            'kelas' => $kelas
        ]);
    }
}
