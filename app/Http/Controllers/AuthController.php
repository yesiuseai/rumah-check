<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

    // Login cepat 1-klik untuk Demo Pemilik Rumah
    public function demoLogin()
    {
        $demoUser = User::where('email', 'demo@rumahcheck.id')->first();

        if (!$demoUser) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun demo pemilik rumah belum tersedia. Jalankan php artisan db:seed.'
            ]);
        }

        Auth::login($demoUser);
        request()->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil masuk sebagai Pemilik Rumah (Hendra Pratama).');
    }

    // Login cepat 1-klik untuk Demo Teknisi Terverifikasi
    public function demoTechnicianLogin()
    {
        $techUser = User::where('email', 'teknisi@rumahcheck.id')->first();

        if (!$techUser) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun demo teknisi belum tersedia. Jalankan php artisan db:seed --class=TechnicianAccountSeeder.'
            ]);
        }

        Auth::login($techUser);
        request()->session()->regenerate();

        return redirect()->route('technician.dashboard')
            ->with('success', 'Berhasil masuk ke Ruang Kerja Teknisi Terverifikasi.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function redirectByRole(User $user)
    {
        if ($user->isTechnician()) {
            return redirect()->route('technician.dashboard');
        }

        return redirect()->route('dashboard');
    }
}