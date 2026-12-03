<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm() {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } else if (Auth::user()->role === 'staff') {
                return redirect()->intended('/staff/dashboard');
            } else {
                return redirect()->intended(route('customer.dashboard'));
            }
        }

        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ],  [
            'email.required'    => 'Email wajib diisi!',
            'email.email'       => 'Format email tidak valid!',
            'password.required' => 'Password wajib diisi!',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->remember)){
            if (Auth::user()->role === 'staff' && Auth::user()->status !== 'aktif') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun staff ini sedang nonaktif. Hubungi admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } else if ($role === 'staff') {
                return redirect()->intended('/staff/dashboard');
            } else {
                return redirect()->intended(route('customer.dashboard'));
            }
        } else {
            return back()->withErrors([
                'email' => 'Email atau Password salah'
            ])->onlyInput('email');
        }
    }

    public function registerForm() {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } else if (Auth::user()->role === 'staff') {
                return redirect()->intended('/staff/dashboard');
            } else {
                return redirect()->intended(route('customer.dashboard'));
            }
        }

        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi!',
            'nama.max'           => 'Nama tidak boleh lebih dari 50 karakter.',
            'email.required'     => 'Email tidak boleh kosong!',
            'email.email'        => 'Format email tidak valid!',
            'email.unique'       => 'Email sudah terdaftar!',
            'password.required'  => 'Password wajib diisi!',
            'password.min'       => 'Password minimal harus 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'status' => 'aktif',
        ]);

        return redirect()->intended(route('login'))->with('success', 'Registrasi berhasil! Silahkan masuk dengan akun yang baru dibuat.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function forgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function checkResetEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email'    => 'Format email tidak valid!',
            'email.exists'   => 'Email tidak terdaftar!',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->role !== 'customer') {
            return back()->withErrors([
                'email' => 'Reset password langsung hanya tersedia untuk akun customer.',
            ])->onlyInput('email');
        }

        session(['reset_email' => $user->email]);

        return redirect()->route('password.reset_form');
    }

    public function resetPasswordForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi!',
            'password.min'       => 'Password minimal harus 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        $user = User::where('email', $email)->firstOrFail();
        $user->update([
            'password' => $request->password,
        ]);

        session()->forget('reset_email');

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diubah. Silakan masuk dengan password baru.');
    }
}