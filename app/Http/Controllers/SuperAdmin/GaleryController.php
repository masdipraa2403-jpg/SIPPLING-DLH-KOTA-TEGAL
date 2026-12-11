<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $galerys = Galery::when($search, function ($query) use ($search) {
            $query->where('nama_kegiatan', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('superadmin.galery.index', compact('galerys', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superadmin.galery.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:20000',
            'keterangan' => 'nullable|string',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'foto.required' => 'Foto wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 20 MB.',
        ]);

        $data = [
            'nama_kegiatan' => $request->nama_kegiatan,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('galery', 'public');
        }

        Galery::create($data);

        return redirect()
            ->route('superadmin.galery.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $galery = Galery::findOrFail($id);

        return view('superadmin.galery.show', compact('galery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $galery = Galery::findOrFail($id);

        return view('superadmin.galery.edit', compact('galery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $galery = Galery::findOrFail($id);

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan' => 'nullable|string',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data = [
            'nama_kegiatan' => $request->nama_kegiatan,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('foto')) {
            if ($galery->foto && Storage::disk('public')->exists($galery->foto)) {
                Storage::disk('public')->delete($galery->foto);
            }

            $data['foto'] = $request->file('foto')->store('galery', 'public');
        }

        $galery->update($data);

        return redirect()
            ->route('superadmin.galery.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $galery = Galery::findOrFail($id);

        if ($galery->foto && Storage::disk('public')->exists($galery->foto)) {
            Storage::disk('public')->delete($galery->foto);
        }

        $galery->delete();

        return redirect()
            ->route('superadmin.galery.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}