<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    //Daftar kategori.
    public function index(Request $request)
    {
        $search = $request->search;
        $kategoris = Kategori::with('bidang')->when($search, function ($query) use ($search) {
            $query->where('nama_layanan', 'like', "%{$search}%")
            ->orWhere('status', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();
        return view('superadmin.kategori.index', compact('kategoris', 'search'));
    }

    //Form tambah kategori.
    public function create()
    {
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        return view('superadmin.kategori.create', compact('bidangs'));
    }

    //Simpan kategori.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'status'       => ['required', Rule::in(['aktif', 'nonaktif'])],
            'bidang_id'    => ['required', 'exists:bidangs,id'],
        ]);
        Kategori::create($validated);
        return redirect()->route('superadmin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    //Detail kategori.
    public function show(Kategori $kategori)
    {
        $kategori->load('bidang');
        return view('superadmin.kategori.show', compact('kategori'));
    }

    //Form edit kategori.
    public function edit(Kategori $kategori)
    {
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        return view('superadmin.kategori.edit', compact('kategori', 'bidangs'));
    }

    //Update kategori.
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'status'       => ['required', Rule::in(['aktif', 'nonaktif'])],
            'bidang_id'    => ['required', 'exists:bidangs,id'],
        ]);
        $kategori->update($validated);
        return redirect()->route('superadmin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    //Hapus kategori.
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('superadmin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}