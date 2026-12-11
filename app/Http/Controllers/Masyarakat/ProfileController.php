<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->load(['profil']);

        return view('masyarakat.profile.index', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        $user->load(['profil']);

        return view('masyarakat.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'profesi' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->update([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        $profil = $user->profil;

        if (!$profil) {
            $profil = $user->profil()->create([
                'profesi' => $validated['profesi'] ?? null,
                'alamat' => $validated['alamat'],
            ]);
        } else {
            $profil->profesi = $validated['profesi'] ?? null;
            $profil->alamat = $validated['alamat'];
        }

        if ($request->hasFile('foto')) {
            if ($profil->foto && Storage::disk('public')->exists($profil->foto)) {
                Storage::disk('public')->delete($profil->foto);
            }

            $profil->foto = $request->file('foto')->store('profil', 'public');
        }

        $profil->save();

        return redirect()
            ->route('masyarakat.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        return view('masyarakat.profile.password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user = auth()->user();

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('masyarakat.profile.index')->with('success', 'Password berhasil diubah.');
    }
}
