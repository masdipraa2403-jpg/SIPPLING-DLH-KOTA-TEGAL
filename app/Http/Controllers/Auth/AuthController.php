<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    //Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    //Proses login
    public function login(Request $request)
    {
        $credentials   = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required','string']
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.'
        ]);
        $user = User::where('email', $credentials['email'])->first();

        // Cek User
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        //Cek status akun
        if ($user->status !== 'aktif') {
            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang nonaktif. Silakan hubungi administrator.',
            ]);
        }

        //Cek Password
        if (!Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    //Menampilkan halaman register untuk aktor masyarakat
    public function showRegister()
    {
        return view('auth.register');
    }

    //Proses registrasi masyarakat
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'alamat'   => ['required', 'string', 'max:1000'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp'    => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'alamat.required'    => 'Alamat wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'nama'      => $validated['nama'],
            'alamat'    => $validated['alamat'],
            'email'     => $validated['email'],
            'no_hp'     => $validated['no_hp'],
            'role'      => 'Masyarakat',
            'bidang_id' => null,
            'status'    => 'aktif',
            'password'  => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('masyarakat.pengaduan.index')
            ->with('success', 'Registrasi berhasil. Selamat datang di SIPLING.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda berhasil logout.');
    }

    //Redirect berdasarkan role
    private function redirectByRole(User $user)
    {
        return match ($user->role) {
            'SuperAdmin'   => redirect()->route('superadmin.dashboard'),
            'KepalaBidang' => redirect()->route('kepalabidang.dashboard'),
            'AdminBidang'  => redirect()->route('admin-bidang.dashboard'),
            'Petugas'      => redirect()->route('petugas.pengaduan.index'),
            'Masyarakat'   => redirect()->route('masyarakat.pengaduan.index'),
            default        => tap(Auth::logout(), function () {
                abort(403, 'Role pengguna tidak valid.');
            }),
        };
    }
}