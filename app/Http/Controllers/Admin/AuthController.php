<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan Login.
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $this->redirectAfterLogin();
        }

        return view('admin.auth.login');
    }

    // Memproses login.

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username atau email wajib diisi.',
            'username.max' => 'Username atau email terlalu panjang.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($request->string('username')->toString());
        $credentials = [
            (filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'name') => $identifier,
            'password' => $request->string('password')->toString(),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (! Auth::user()->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['username' => 'Akun Anda tidak memiliki akses ke dashboard.']);
            }
            $request->session()->regenerate();

            return $this->redirectAfterLogin();
        }

        return back()->withErrors(['username' => 'Username/email atau password salah.'])->withInput($request->only('username'));
    }

    // Mengakhiri sesi.

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }

    // Menangani redirect After Login.

    private function redirectAfterLogin()
    {
        return redirect()->route(
            Auth::user()->isSuperAdmin() ? 'admin.dashboard' : 'pegawai.dashboard'
        );
    }
}
