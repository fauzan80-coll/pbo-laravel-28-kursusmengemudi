<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function admin(): View
    {
        return view('auth.login', [
            'role' => 'admin',
            'title' => 'Login Admin',
            'subtitle' => 'Masuk untuk mengelola kursus mengemudi',
        ]);
    }

    public function member(): View
    {
        return view('auth.login', [
            'role' => 'member',
            'title' => 'Login Anggota',
            'subtitle' => 'Lihat jadwal, kuota, dan informasi kursus Anda',
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $role = $request->input('role');
        if (!in_array($role, ['admin', 'member'], true)) {
            abort(404);
        }

        if (Auth::attempt(array_merge($credentials, ['role' => $role]), $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(
                $role === 'admin' ? route('dashboard') : route('member.dashboard')
            );
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai untuk login '.$role.'.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.member');
    }
}
