<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman form login.
     *
     * Route: GET /login
     */
    public function create()
    {
        // Breeze secara default menaruh view login di resources/views/auth/login.blade.php
        return view('auth.login');
    }

    /**
     * Proses autentikasi (login).
     *
     * Route: POST /login
     */
    public function store(Request $request)
    {
        // Validasi input email dan password
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Coba login dengan data yang sudah tervalidasi
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Jika gagal, lempar ValidationException agar kembali ke form dengan pesan error
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // Jika berhasil, regenerate session untuk mencegah session fixation
        $request->session()->regenerate();

        // Ambil user yang baru saja login
        $user = Auth::user();

        // Redirect berdasarkan role
        if ($user->isAdmin()) {
            // Jika role = 'admin', redirect ke /admin/home
            return redirect()->intended('/admin/home');
        }

        // Jika bukan admin (otomatis dianggap 'user'), redirect ke /home
        return redirect()->intended('/home');
    }

    /**
     * Proses logout.
     *
     * Route: POST /logout
     */
    public function destroy(Request $request)
    {
        // Logout user
        Auth::guard('web')->logout();

        // Invalidasi session dan regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke homepage (atau halaman lain jika diinginkan)
        return redirect('/');
    }
}
