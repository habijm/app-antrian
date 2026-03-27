<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\AntrianController;

// Route::get('/', function () {
//     return view('home.index');
// });

Route::get('/', [AntrianController::class, 'guest'])->name('antrian.guest');

Route::post('/ambil', [AntrianController::class, 'store'])->name('antrian.store');
// Route::get('/panggil/{id}', [AntrianController::class, 'panggil'])->name('antrian.panggil');  


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    Route::get('/admin', [AntrianController::class, 'admin'])->name('antrian.admin');
    Route::get('/daftarantrian', [AntrianController::class, 'daftarantrian'])->name('daftarantrian');
    Route::get('/panggil/{id}/loket/{loket}', [AntrianController::class, 'panggil'])->name('antrian.panggil');
    Route::resource('lokets', LoketController::class);
    Route::patch('lokets/{loket}/toggle', [LoketController::class, 'toggle'])->name('lokets.toggle');
    Route::post('/pilih-loket/{id}', [AntrianController::class, 'pilihLoket'])->name('pilih.loket');
    Route::post('/antrian/panggil', [AntrianController::class, 'panggilAntrian'])->name('panggil.antrian');
    Route::post('/antrian/selesai', [AntrianController::class, 'selesaikanAntrian'])->name('selesai.antrian');
    Route::post('/antrian/next', [AntrianController::class, 'panggilAntrianSelanjutnya'])->name('next.antrian');
});

Route::get('/waiting', function () {
    return view('home.waiting');
})->name('waiting');


// Route logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
