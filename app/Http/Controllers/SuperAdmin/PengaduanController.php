<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    //Menampilkan seluruh daftar pengaduan.
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenisPengajuan = $request->input('jenis_pengajuan', 'semua');

        $pengaduans = Pengaduan::with(['masyarakat', 'kategori', 'bidang'])
            // Filter berdasarkan jenis pengajuan
            ->when(
                in_array($jenisPengajuan, ['pengaduan', 'permohonan']),
                function ($query) use ($jenisPengajuan) {
                    $query->where('jenis_pengajuan', $jenisPengajuan);
                }
            )
            // Pencarian data
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%')
                        ->orWhere('lokasi', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%')
                        ->orWhereHas('masyarakat', function ($q) use ($search) {
                            $q->where('nama', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('kategori', function ($q) use ($search) {
                            $q->where('nama_layanan', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('bidang', function ($q) use ($search) {
                            $q->where('nama_bidang', 'like', '%' . $search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('superadmin.pengaduan.index', compact(
            'pengaduans',
            'search',
            'jenisPengajuan'
        ));
    }

    //Menampilkan detail pengaduan beserta penanganannya.
    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['masyarakat', 'kategori', 'bidang', 'penanganan.petugas']);
        return view('superadmin.pengaduan.show', compact('pengaduan'));
    }

    //Menghapus pengaduan.
    public function destroy(Pengaduan $pengaduan)
    {
        $pengaduan->load('penanganan');
        if ($pengaduan->foto && Storage::disk('public')->exists($pengaduan->foto)) {
            Storage::disk('public')->delete($pengaduan->foto);
        }
        foreach ($pengaduan->penanganan as $penanganan) {
            if ($penanganan->file_hasil && Storage::disk('public')->exists($penanganan->file_hasil)) {
                Storage::disk('public')->delete($penanganan->file_hasil);
            }
        }
        $pengaduan->delete();
        return redirect()->route('superadmin.pengaduan.index')->with('success', 'Data pengaduan berhasil dihapus.');
    }
}