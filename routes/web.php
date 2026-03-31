<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout.manual');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registration-success', function () {

    if (!session('nomer_test')) {
        return redirect()->route('login');
    }

    return view('auth.registration-succes');
})->name('registration.success');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');
});

// Routes untuk ADMIN
Route::middleware(['auth:sanctum', 'verified', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard dengan stats
    Route::get('/dashboard', function () {
        $stats = [
            'total' => \App\Models\CalonMahasiswa::count(),
            'lulus' => \App\Models\CalonMahasiswa::where('status_kelulusan', 'lulus')->count(),
            'tidak_lulus' => \App\Models\CalonMahasiswa::where('status_kelulusan', 'tidak_lulus')->count(),
            'belum_test' => \App\Models\CalonMahasiswa::where('status_test', 'belum')->count(),
            'sudah_test' => \App\Models\CalonMahasiswa::where('status_test', 'sudah')->count(),
            'daftar_ulang' => \App\Models\CalonMahasiswa::where('daftar_ulang', 'sudah')->count(),
        ];

        $recentCalonMahasiswa = \App\Models\CalonMahasiswa::latest()->take(5)->get();

        $jurusanStats = \App\Models\CalonMahasiswa::select('jurusan_pilihan')
            ->whereNotNull('jurusan_pilihan')
            ->get()
            ->groupBy('jurusan_pilihan')
            ->map(fn($group) => $group->count())
            ->toArray();

        return view('admin.dashboard', compact('stats', 'recentCalonMahasiswa', 'jurusanStats'));
    })->name('dashboard');
    
    // Route CRUD Calon Mahasiswa
    Route::get('/calon-mahasiswa', function() {
        return view('admin.calon-mahasiswa.index');
    })->name('calon-mahasiswa.index');
    
    Route::get('/calon-mahasiswa/create', function() {
        return view('admin.calon-mahasiswa.create');
    })->name('calon-mahasiswa.create');
    
    Route::get('/calon-mahasiswa/{id}/edit', function($id) {
        return view('admin.calon-mahasiswa.edit', ['id' => $id]);
    })->name('calon-mahasiswa.edit');
    
    // Route CRUD Soal Test - PAKE WRAPPER VIEW ✅
    Route::get('/soal-test', function() {
        return view('admin.soal-test.index');
    })->name('soal-test.index');
    
    Route::get('/soal-test/create', function() {
        return view('admin.soal-test.create');
    })->name('soal-test.create');
    
    Route::get('/soal-test/{id}/edit', function($id) {
        return view('admin.soal-test.edit', ['id' => $id]);
    })->name('soal-test.edit');
    
    // Route Hasil Test & Kelulusan
    Route::get('/hasil-test', function() {
        return view('admin.hasil-test.index');
    })->name('hasil-test.index');
    
    // Route Verifikasi Daftar Ulang
    Route::get('/daftar-ulang', function() {
        return view('admin.daftar-ulang.index');
    })->name('daftar-ulang.index');

    
});

// Routes untuk USER (Calon Mahasiswa)
Route::middleware(['auth:sanctum', 'verified', 'isUser'])->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Route Profil & Data Diri
    Route::get('/profil', [App\Http\Controllers\User\ProfileController::class, 'index'])->name('profil');
    Route::put('/profil', [App\Http\Controllers\User\ProfileController::class, 'update'])->name('profil.update');

    // Route Test
    Route::get('/test', function () {
        return view('user.test');
    })->name('test');

    // Route Hasil Test
    Route::get('/hasil', function () {
        return view('user.hasil');
    })->name('hasil');

    // Route Daftar Ulang
    Route::get('/daftar-ulang', function () {
        return view('user.daftar-ulang');
    })->name('daftar-ulang');
});
