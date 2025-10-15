<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaDpmController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\AspirasiMahasiswaController;
use App\Http\Controllers\IsuKampusController;
use App\Http\Controllers\KeaktifanOrganisasiController;
use App\Http\Controllers\KomisiController;
use App\Http\Controllers\LPJKegiatanController;
use App\Http\Controllers\ProposalKegiatanController;
use App\Http\Controllers\SummernoteController;
use App\Http\Controllers\LandingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [LandingController::class, 'index'])->name('landing');
// Route::get('/aspirasi_create', [LandingController::class, 'create'])->name('aspirasi_create');
Route::post('/aspirasi', [AspirasiMahasiswaController::class, 'store'])->name('aspirasi.store');
Route::get('/isu-publik', [LandingController::class, 'publik'])->name('isu_publik');
Route::get('/isu-publik/{kategori}', [LandingController::class, 'publikByKategori'])->name('isu_publik.kategori');
Route::get('/keaktifan_create', [LandingController::class, 'publikCreate'])->name('keaktifan_create');
Route::post('/keaktifan', [KeaktifanOrganisasiController::class, 'store'])->name('keaktifan.store');
Route::get('/lpj-create', [LandingController::class, 'LPJCreate'])->name('lpj-create');
Route::post('/lpj-organisasi', [LPJKegiatanController::class, 'store'])->name('lpj-organisasi.store');
Route::get('/proposal-create', [LandingController::class, 'ProposalCreate'])->name('proposal-create');
Route::post('/proposal-kegiatan', [ProposalKegiatanController::class, 'store'])->name('proposal-kegiatan.store');
Route::get('/komisiList', [LandingController::class, 'komisiLanding'])->name('komisiList');


// Auth::routes();

Auth::routes(['register' => false]);
Auth::routes(['password.request' => false]);

Route::get('/register', function () {
    return redirect('/login');
});
Route::get('/passwords/reset', function () {
    return redirect('/login');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', 'HomeController@index')
        ->middleware('auth')
        ->name('dashboard');
    
    Route::get('/profile', 'ProfileController@index')
        ->middleware('auth')
        ->name('profile');
    Route::put('/profile', 'ProfileController@update')
        ->middleware('auth')
        ->name('profile.update');
    
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    Route::resource('anggota-dpm', AnggotaDpmController::class)
        ->middleware('auth');

    Route::resource('isu-kampus', IsuKampusController::class)
        ->middleware('auth');
    Route::post('/summernote/upload', [SummernoteController::class, 'upload'])
        ->name('summernote.upload');

    Route::get('/visi-misi', [VisiMisiController::class, 'index'])
        ->middleware('auth')
        ->name('visi-misi.index');
    Route::put('/visi-misi', [VisiMisiController::class, 'update'])
        ->middleware('auth')
        ->name('visi-misi.update');

    Route::get('/aspirasi', [AspirasiMahasiswaController::class, 'index'])
        ->middleware('auth')
        ->name('aspirasi.index');
    Route::put('/aspirasi/{id}/status', [AspirasiMahasiswaController::class, 'setujui'])
        ->middleware('auth')
        ->name('aspirasi.setujui');
    Route::delete('/aspirasi/{id}', [AspirasiMahasiswaController::class, 'destroy'])
        ->middleware('auth')
        ->name('aspirasi.destroy');

    Route::get('/keaktifan', [KeaktifanOrganisasiController::class, 'index'])
        ->middleware('auth')
        ->name('keaktifan.index');
    Route::get('/keaktifan/{id}/edit', [KeaktifanOrganisasiController::class, 'edit'])
        ->middleware('auth')
        ->name('keaktifan.edit');
    Route::put('/keaktifan/{id}', [KeaktifanOrganisasiController::class, 'update'])
        ->middleware('auth')
        ->name('keaktifan.update');
    Route::delete('/keaktifan/{id}', [KeaktifanOrganisasiController::class, 'destroy'])
        ->middleware('auth')
        ->name('keaktifan.destroy');

    Route::get('/lpj-organisasi', [LPJKegiatanController::class, 'index'])
        ->middleware('auth')
        ->name('lpj-organisasi.index');
    Route::get('/lpj-organisasi/{id}/edit', [LPJKegiatanController::class, 'edit'])
        ->middleware('auth')
        ->name('lpj-organisasi.edit');
    Route::put('/lpj-organisasi/{id}', [LPJKegiatanController::class, 'update'])
        ->middleware('auth')
        ->name('lpj-organisasi.update');
    Route::delete('/lpj-organisasi/{id}', [LPJKegiatanController::class, 'destroy'])
        ->middleware('auth')
        ->name('lpj-organisasi.destroy');
    Route::get('/lpj-organisasi/{id}/download', [LPJKegiatanController::class, 'download'])
        ->middleware('auth')
        ->name('lpj-organisasi.download');

    Route::get('/proposal-kegiatan', [ProposalKegiatanController::class, 'index'])
        ->middleware('auth')
        ->name('proposal-kegiatan.index');
    Route::get('/proposal-kegiatan/{id}/edit', [ProposalKegiatanController::class, 'edit'])
        ->middleware('auth')
        ->name('proposal-kegiatan.edit');
    Route::put('/proposal-kegiatan/{id}', [ProposalKegiatanController::class, 'update'])
        ->middleware('auth')
        ->name('proposal-kegiatan.update');
    Route::delete('/proposal-kegiatan/{id}', [ProposalKegiatanController::class, 'destroy'])
        ->middleware('auth')
        ->name('proposal-kegiatan.destroy');
    Route::get('/proposal-kegiatan/{id}/download', [ProposalKegiatanController::class, 'download'])
        ->middleware('auth')
        ->name('proposal-kegiatan.download');

    Route::resource('/komisi', KomisiController::class)
        ->middleware('auth');
});
