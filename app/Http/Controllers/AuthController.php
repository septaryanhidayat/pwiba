<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->homeRoute());
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login gagal. Demi keamanan, silakan coba kembali dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $user = Auth::user();
            $fallbackHome = $user->homeRoute();

            if ($user->isBendahara()) {
                $intended = session()->pull('url.intended');
                if (is_string($intended)) {
                    $intendedHost = parse_url($intended, PHP_URL_HOST);
                    $isSameHost = $intendedHost === null || strcasecmp($intendedHost, $request->getHost()) === 0;
                    $intendedPath = parse_url($intended, PHP_URL_PATH) ?: '';

                    if ($isSameHost && ($intendedPath === '/admin/laporan-keuangan' || str_starts_with($intendedPath, '/admin/laporan-keuangan/'))) {
                        return redirect()->to($intended)->with('success', 'Selamat datang kembali, '.$user->name);
                    }
                }

                return redirect()->to($fallbackHome)->with('success', 'Selamat datang kembali, '.$user->name);
            }

            return redirect()->intended($fallbackHome)->with('success', 'Selamat datang kembali, '.$user->name);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
