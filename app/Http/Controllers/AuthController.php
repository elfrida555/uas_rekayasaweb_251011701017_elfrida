<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(string $role)
    {
        if (!in_array($role, ['admin', 'peminjam'])) {
            abort(404);
        }

        return view('auth.login', compact('role'));
    }

    public function login(Request $request, string $role)
    {
        if (!in_array($role, ['admin', 'peminjam'])) {
            abort(404);
        }

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials['role'] = $role;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/' . $role . '/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman register pengguna
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses pendaftaran akun pengguna
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'peminjam',
        ]);

        return redirect('/login/peminjam')
            ->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
