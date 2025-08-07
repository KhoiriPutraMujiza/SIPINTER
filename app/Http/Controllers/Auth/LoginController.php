<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse; // Tambahkan ini untuk tipe return RedirectResponse

class LoginController extends Controller
{
    /**
     * Menampilkan formulir login.
     * Mengarahkan kembali jika user sudah login.
     */
    public function login() // Mengubah nama metode dari showLoginForm() menjadi login()
    {
        if (Auth::check()) {
            return back(); // Mengarahkan kembali ke halaman sebelumnya jika sudah login
        }
        return view('pages.auth.login');
    }

    /**
     * Menangani proses otentikasi login.
     * Menggunakan struktur yang Anda inginkan.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'nip' => ['required', 'string'], // Validasi untuk NIP
            'password' => ['required'],
        ]);

        // Siapkan kredensial untuk otentikasi, termasuk is_active
        $credentials = [
            'nip' => $request->nip,
            'password' => $request->password,
            'is_active' => true, // Pastikan user aktif
        ];

        // Coba otentikasi menggunakan NIP
        // Tambahkan $request->remember jika ada checkbox 'ingat saya' di form
        if (Auth::attempt($credentials, $request->boolean('remember'))) { // Menggunakan $request->boolean('remember')
            $request->session()->regenerate(); // Regenerasi ID sesi untuk keamanan

            // Redirect ke dashboard setelah login berhasil
            return redirect()->intended('dashboard'); // Menggunakan 'dashboard' sebagai path default
        }

        // Jika otentikasi gagal, kembalikan ke form login dengan error
        // PERBAIKAN: Menggunakan back() untuk redirect dan withErrors() untuk pesan error
        return back()->withErrors([
            'nip' => __('NIP atau password yang Anda masukkan salah atau akun tidak aktif.'), // Pesan error disesuaikan
        ])->onlyInput('nip'); // Hanya input 'nip' yang dipertahankan
    }

    /**
     * Menangani proses logout.
     */
    public function logout(Request $request)
    {
         if (!Auth::check()) {
            return redirect('/'); // Mengarahkan kembali ke halaman sebelumnya jika sudah login
        }
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Redirect ke halaman utama atau halaman login
    }
}
