<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    //Menampilkan daftar bidang
    public function index(Request $request)
    {
        $search = $request->input('search');
        $bidangs = Bidang::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_bidang', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();
        return view('superadmin.bidang.index', compact('bidangs', 'search'));
    }

    //Menampilkan form tambah bidang
    public function create()
    {
        return view('superadmin.bidang.create');
    }

    // Menyimpan bidang
    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang'      => 'required|string|max:50',
            'deskripsi_bidang' => 'nullable|string',
        ], [
            'nama_bidang.required' => 'Nama bidang tidak boleh kosong.',
            'nama_bidang.max'      => 'Nama bidang maksimal 50 karakter.',
        ]);

        Bidang::create([
            'nama_bidang'      => $request->nama_bidang,
            'deskripsi_bidang' => $request->deskripsi_bidang,
        ]);
        return redirect()->route('superadmin.bidang.index')->with('success', 'Data bidang berhasil ditambahkan.');
    }

    //Menampilkan detail bidang
    public function show(Bidang $bidang)
    {
        return view('superadmin.bidang.show', compact('bidang'));
    }

    //Menampilkan form edit
    public function edit(Bidang $bidang)
    {
        return view('superadmin.bidang.edit', compact('bidang'));
    }

    //Memperbarui bidang
    public function update(Request $request, Bidang $bidang) 
    {
        $request->validate([
            'nama_bidang'      => 'required|string|max:50',
            'deskripsi_bidang' => 'nullable|string',
        ], [
            'nama_bidang.required' => 'Nama bidang tidak boleh kosong.',
            'nama_bidang.max'      => 'Nama bidang maksimal 50 karakter.',
        ]);
        $bidang->update([
            'nama_bidang'      => $request->nama_bidang,
            'deskripsi_bidang' => $request->deskripsi_bidang,
        ]);
        return redirect()->route('superadmin.bidang.index')->with('success','Data bidang berhasil diperbarui.');
    }

    //Menghapus bidang
    public function destroy(Bidang $bidang)
    {
        $bidang->delete();
        return redirect()->route('superadmin.bidang.index')->with('success', 'Data bidang berhasil dihapus.');
    }
}