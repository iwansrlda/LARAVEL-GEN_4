<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KelasController extends Controller
{
       public function index()
    {
        $namaKelas = "PPL";
        $waliKelas = "Bapak Fajri";

        return view('p3.kelas', [
            'namaKelas' => $namaKelas,
            'waliKelas' => $waliKelas
        ]);
    }
}
