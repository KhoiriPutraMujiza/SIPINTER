<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatauserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\LokasiKantorController;
use Illuminate\Support\Facades\Auth;

// --------------------------------------------
// Rute Login (Tidak Memerlukan Autentikasi)
// --------------------------------------------
// Menampilkan form login
Route::get('/login', [LoginController::class, 'login'])->name('login');
// Memproses login POST
Route::post('/login', [LoginController::class, 'authenticate']);

// --------------------------------------------
// Rute Halaman Awal (Root URL)
// Mengarahkan root URL ke halaman login jika belum login, atau ke dashboard jika sudah.
// Rute ini harus di luar middleware 'auth' agar bisa diakses oleh pengguna yang belum login
// dan melakukan pengecekan autentikasi secara manual.
// --------------------------------------------
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// --------------------------------------------
// Rute yang Memerlukan Autentikasi (Middleware 'auth')
// Semua rute di dalam grup ini hanya bisa diakses oleh pengguna yang sudah login.
// Jika belum login, Laravel akan otomatis mengarahkan ke rute 'login'.
// --------------------------------------------
Route::middleware('auth')->group(function () {
    // Rute Logout (memerlukan autentikasi untuk menjalankan proses logout)
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Rute Dashboard (dapat diakses oleh setiap pengguna yang terautentikasi)
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    // --------------------------------------------
    // Rute Khusus Admin (Hanya dapat diakses oleh peran 'admin')
    // Grup ini mencakup Manajemen Datauser dan Role, serta operasi CRUD Lokasi Kantor.
    // --------------------------------------------
    Route::middleware('role:Admin')->group(function () {
        // Rute Manajemen Datauser - CRUD Lengkap
        Route::prefix('datauser')->name('datauser.')->group(function () {
            // Menampilkan daftar semua user
            Route::get('/', [DatauserController::class, 'index'])->name('index');
            // Menampilkan form untuk membuat user baru
            Route::get('/create', [DatauserController::class, 'create'])->name('create');
            // Menyimpan user baru ke database
            Route::post('/', [DatauserController::class, 'store'])->name('store');
            // Menampilkan detail user tertentu
            Route::get('/{user}', [DatauserController::class, 'show'])->name('show');
            // Menampilkan form untuk mengedit user tertentu
            Route::get('/{user}/edit', [DatauserController::class, 'edit'])->name('edit');
            // Memperbarui user tertentu di database
            Route::put('/{user}', [DatauserController::class, 'update'])->name('update');
            // Menghapus user tertentu dari database
            Route::delete('/{user}', [DatauserController::class, 'destroy'])->name('destroy');

            // Aksi tambahan
            Route::put('/{user}/reset-password', [DatauserController::class, 'resetPassword'])->name('reset-password');
            // Pastikan nama metode di DatauserController adalah `toggleStatus` (camelCase)
            Route::put('/{user}/toggle-status', [DatauserController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Rute Manajemen Role - CRUD Lengkap
        Route::prefix('role')->name('role.')->group(function () {
            // Menampilkan daftar semua role
            Route::get('/', [RoleController::class, 'index'])->name('index');
            // Menampilkan form untuk membuat role baru
            Route::get('/create', [RoleController::class, 'create'])->name('create');
            // Menyimpan role baru ke database
            Route::post('/', [RoleController::class, 'store'])->name('store');
            // Menampilkan detail role tertentu
            Route::get('/{role}', [RoleController::class, 'show'])->name('show');
            // Menampilkan form untuk mengedit role tertentu
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
            // Memperbarui role tertentu di database
            Route::put('/{role}', [RoleController::class, 'update'])->name('update');
            // Menghapus role tertentu dari database
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        });

        // Rute Manajemen Lokasi Kantor - CRUD (Hanya Admin)
        Route::prefix('lokasi-kantor')->name('lokasi-kantor.')->group(function () {
            // Rute untuk operasi CREATE
            Route::get('/create', [LokasiKantorController::class, 'create'])->name('create');
            Route::post('/', [LokasiKantorController::class, 'store'])->name('store');
            // Rute untuk operasi UPDATE
            Route::get('/{lokasiKantor}/edit', [LokasiKantorController::class, 'edit'])->name('edit');
            Route::put('/{lokasiKantor}', [LokasiKantorController::class, 'update'])->name('update');
            // Rute untuk operasi DELETE
            Route::delete('/{lokasiKantor}', [LokasiKantorController::class, 'destroy'])->name('destroy');
        });

    }); // Akhir dari grup middleware 'role:Admin'

    // --------------------------------------------
    // Rute Lokasi Kantor - Read Only (Dapat diakses oleh 'admin', 'supervisor', 'operator')
    // Admin juga akan memiliki akses read melalui grup di atas, ini untuk Supervisor/Operator.
    // --------------------------------------------
    Route::middleware('role:Admin,Supervisor,Operator')->group(function () {
        Route::prefix('lokasi-kantor')->name('lokasi-kantor.')->group(function () {
            // Menampilkan daftar semua lokasi kantor (READ)
            Route::get('/', [LokasiKantorController::class, 'index'])->name('index');
            // Menampilkan detail lokasi kantor tertentu (READ)
            Route::get('/{lokasiKantor}', [LokasiKantorController::class, 'show'])->name('show');
        });
    }); // Akhir dari grup middleware 'role:Admin,Supervisor,Operator'

    // --------------------------------------------
    // Rute untuk Operator dan Supervisor (Log Aktivitas) - masih dikomentari
    // Anda bisa mengaktifkan ini dan menambahkan middleware otorisasi jika diperlukan.
    // Contoh penggunaan middleware role:
    // Route::middleware('role:Operator,Supervisor,Admin')->group(function () {
    //      Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log-aktivitas.index');
    // });
    // --------------------------------------------

}); // Akhir dari grup middleware 'auth'
