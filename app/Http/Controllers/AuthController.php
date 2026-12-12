<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

// ==== BERSAMA (dipakai semua modul) ====
// Login, Register, dan Logout untuk seluruh aplikasi
class AuthController extends Controller
{
    // ---------- LOGIN ----------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))
                ->with('pesan', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Incorrect email or password.'])->onlyInput('email');
    }

    // ---------- REGISTER ----------
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:100|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique'       => 'This email is already registered, please log in.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        // Akun baru selalu role 'patient' (hak paling kecil).
        // Role tidak diambil dari form supaya orang tidak bisa daftar sebagai admin.
        $user = new User($data);
        $user->role = 'patient';
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('pesan', 'Account created. Welcome, ' . $user->name . '!');
    }

    // ---------- LOGOUT ----------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('pesan', 'You have been logged out.');
    }
}
