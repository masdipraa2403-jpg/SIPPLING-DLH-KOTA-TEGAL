<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    //Menampilkan daftar user.
    public function index(Request $request)
    {
        $search = $request->input('search');
        $users = User::with(['bidang', 'profil'])->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('no_hp', 'like', '%' . $search . '%')
                    ->orWhere('role', 'like', '%' . $search . '%');
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();
        return view('superadmin.users.index', compact('users', 'search'));
    }

    //Menampilkan form tambah user.
    public function create()
    {
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        return view('superadmin.users.create', compact('bidangs'));
    }

    //Menyimpan user baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'      => ['required', Rule::in(['SuperAdmin', 'KepalaBidang', 'AdminBidang', 'Petugas', 'Masyarakat'])],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
            'status'    => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $bidangId = $validated['bidang_id'] ?? null;
            if ($validated['role'] === 'Masyarakat') {$bidangId = null;}

            $user = User::create([
                'nama'      => $validated['nama'],
                'email'     => $validated['email'],
                'role'      => $validated['role'],
                'bidang_id' => $bidangId,
                'status'    => $validated['status'],
                'password'  => Hash::make($validated['password']),
            ]);
        });
        return redirect()->route('superadmin.users.index')->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    //Menampilkan detail user.
    public function show(User $user)
    {
        $user->load(['bidang', 'profil']);
        return view('superadmin.users.show', compact('user'));
    }

    //Menampilkan form edit user.
    public function edit(User $user)
    {
        $user->load('profil');
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        return view('superadmin.users.edit', compact('user', 'bidangs'));
    }

    //Memperbarui user.
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'      => ['required', Rule::in(['SuperAdmin', 'KepalaBidang', 'AdminBidang', 'Petugas', 'Masyarakat'])],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
            'status'    => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $validated, $user) {
            $bidangId = $validated['bidang_id'] ?? null;
            if ($validated['role'] === 'Masyarakat') {$bidangId = null;}

            $userData = [
                'nama'      => $validated['nama'],
                'email'     => $validated['email'],
                'role'      => $validated['role'],
                'bidang_id' => $bidangId,
                'status'    => $validated['status'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
        });
        return redirect()->route('superadmin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    //Menghapus user.
    public function destroy(User $user)
    {
        DB::transaction(function () use ($user) {
            if ($user->profil && $user->profil->foto && Storage::disk('public')->exists($user->profil->foto)) {
                Storage::disk('public')->delete($user->profil->foto);
            }
            $user->delete();
        });
        return redirect()->route('superadmin.users.index')->with('success', 'Data pengguna berhasil dihapus.');
    }

    //Reset password user ke password default.
    public function resetPassword(User $user)
    {
        $user->update(['password' => Hash::make('12345678'),]);
        return redirect()->route('superadmin.users.edit', $user->id)->with('success', 'Password pengguna berhasil direset menjadi 12345678.');
    }
}