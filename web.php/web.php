<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\ProfilController;  
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

// Route dgn value
Route::get('/hello', function () {
    return 'Hello World !';
});

// Routr denagn parameter
Route::get('/pegawai/{nama}/{divisi}', function ($nama, $divisi) {
    return "Nama Pegawai : 'Xwann'<br/>Departemen : '.$divisi";
});

// Route redirect views
Route::get('/kabar', function () {
    return view('p3.kondisi');
});

// Route to UserController
Route::get("/user",[UserController::class, 'index']);

// Route to SantriController
Route::get("/iwann",[SantriController::class, 'datasantri']);

// Route to ProfilController
Route::get('/profil', [ProfilController::class, 'index']);

// Route to KelasController
Route::get('/kelas', [KelasController::class, 'index']);

// Route to MahasiswaController
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);