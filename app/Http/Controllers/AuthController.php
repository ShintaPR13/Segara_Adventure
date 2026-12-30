<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

                // Login customer hanya untuk akun pelanggan. Admin masuk lewat /admin/masuk.
        if (Auth::attempt($data + ['role' => 'pelanggan'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validateWithBag('daftar', [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:100', 'unique:users,email'],
            'no_telepon'   => ['required', 'string', 'max:20'],
            'password'     => ['required', 'min:8', 'confirmed'],
            'setuju'       => ['accepted'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email ini sudah terdaftar. Silakan masuk.',
            'no_telepon.required'   => 'Nomor WhatsApp wajib diisi.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'    => 'Ulangi kata sandi tidak sama.',
            'setuju.accepted'       => 'Anda harus menyetujui Syarat & Ketentuan.',
        ]);

        $user = User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'email'        => $data['email'],
            'no_telepon'   => $data['no_telepon'],
            'password'     => Hash::make($data['password']),
            'role'         => 'pelanggan',
        ]);

        // Tidak langsung login: arahkan ke halaman login dulu
        return redirect()->route('login')
            ->with('sukses', 'Pendaftaran berhasil. Silakan masuk dengan akun Anda.')
            ->withInput(['email' => $user->email]);
    }

        public function logout(Request $request)
    {
        $wasAdmin = $request->user()?->role === 'admin';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $wasAdmin ? redirect()->route('admin.login') : redirect('/');
    }
}