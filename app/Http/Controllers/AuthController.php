<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Anggota;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan Form Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Login Admin & Siswa
    public function login(Request $request)
    {
        $request->validate([
            'role'     => 'required|in:admin,anggota',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($request->role === 'admin') {
            $user = Admin::where('username', $request->username)->first();

            if ($user && Hash::check($request->password, $user->password)) {
                session([
                    'role'     => 'admin',
                    'user_id'  => $user->id_admin,
                    'username' => $user->username
                ]);
                return redirect()->route('dashboard.admin');
            }
        } else {
            $user = Anggota::where('username', $request->username)->first();

            if ($user && Hash::check($request->password, $user->password)) {
                session([
                    'role'     => 'anggota',
                    'user_id'  => $user->id_anggota,
                    'nama'     => $user->nama,
                    'username' => $user->username
                ]);
                return redirect()->route('dashboard.siswa');
            }
        }

        return back()->withErrors(['login_error' => 'Username atau password salah!'])->withInput();
    }

    // Menampilkan Form Register Siswa
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses Registrasi Siswa
    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'kelas'    => 'required|string|max:50',
            'username' => 'required|string|max:50|unique:anggota,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Anggota::create([
            'nama'     => $request->nama,
            'kelas'    => $request->kelas,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses Logout (Aman dari Error 419 Page Expired)
    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}