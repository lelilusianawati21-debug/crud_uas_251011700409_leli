<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KamarController;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $kamars = Kamar::latest()->get();
    return view('beranda', compact('kamars'));
})->name('beranda');

Route::get('/fasilitas', function () {
    return view('fasilitas');
})->name('fasilitas');

Route::get('/restoran', function () {
    return view('restoran');
})->name('restoran');

Route::get('/galeri', function () {
    $kamars = Kamar::latest()->get();
    return view('galeri', compact('kamars'));
})->name('galeri');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', function (Request $request) {
    $request->validate([
        'nama' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'pesan' => 'required|string|max:1000',
    ]);

    return redirect()->route('contact')->with('success', 'Pesan Anda berhasil dikirim.');
})->name('contact.kirim');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('dashboard', function () {
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status', 'Tersedia')->count();
        $kamarTerisi = Kamar::where('status', 'Terisi')->count();

        return view('admin.dashboard', compact('totalKamar', 'kamarTersedia', 'kamarTerisi'));
    })->name('dashboard.index');

    Route::get('kamar/export-pdf', [KamarController::class, 'exportPdf'])->name('kamar.exportPdf');
    Route::resource('kamar', KamarController::class);
});