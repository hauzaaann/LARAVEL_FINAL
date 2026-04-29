<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MapelController;

Route::get('/', function () {
    return redirect('/biodata');
});


Route::get('/biodata', [SiswaController::class, 'index']);
Route::get('/form', [SiswaController::class, 'form']);
Route::post('/submit', [SiswaController::class, 'submit']);

Route::get('/edit/{id}', [SiswaController::class, 'edit']);
Route::post('/update/{id}', [SiswaController::class, 'update']);

Route::get('/hapus/{id}', [SiswaController::class, 'hapus']);


Route::get('/guru', [GuruController::class, 'index']);
Route::get('/guru/form', [GuruController::class, 'form']);
Route::post('/guru/submit', [GuruController::class, 'submit']);

Route::get('/guru/edit/{id}', [GuruController::class, 'edit']);
Route::post('/guru/update/{id}', [GuruController::class, 'update']);

Route::get('/guru/hapus/{id}', [GuruController::class, 'hapus']);

Route::get('/mapel', [MapelController::class, 'index']);
Route::get('/mapel/form', [MapelController::class, 'form']);
Route::post('/mapel/submit', [MapelController::class, 'submit']);

Route::get('/mapel/edit/{id}', [MapelController::class, 'edit']);
Route::post('/mapel/update/{id}', [MapelController::class, 'update']);

Route::get('/mapel/hapus/{id}', [MapelController::class, 'hapus']);