<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    /**
     * Tampilkan form login admin.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Tangani permintaan login.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Coba login menggunakan guard 'admin'
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            // Jika berhasil, arahkan ke halaman projects
            return redirect()->intended(route('projects.index'));
        }

        // Jika gagal, kembalikan ke login dengan pesan error
        return back()->with('error', 'Username atau password salah.');
    }

    /**
     * Tangani proses logout.
     */
    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Arahkan ke homepage
    }
}