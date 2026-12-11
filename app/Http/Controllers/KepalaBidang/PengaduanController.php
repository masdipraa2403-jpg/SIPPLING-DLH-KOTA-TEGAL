<?php

namespace App\Http\Controllers\KepalaBidang;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class PengaduanController extends Controller
{
    //Menampilkan daftar pengaduan sesuai bidang Admin.
    public function index(Request $request)
    {
        $user = Auth::user();
        $bidangId = Auth::user()->bidang_id;
        $search = $request->input('search');
        $jenisPengajuan = $request->input('jenis_pengajuan', 'semua');

        $pengaduans = Pengaduan::with(['masyarakat', 'kategori', 'bidang'])
            // Batasi data sesuai bidang admin yang login
            ->where('bidang_id', $bidangId)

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
                        ->orWhere('lokasi', 'like', '%' . $search . '%')
                        ->orWhereHas('masyarakat', function ($q) use ($search) {
                            $q->where('nama', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('kategori', function ($q) use ($search) {
                            $q->where('nama_layanan', 'like', '%' . $search . '%');
                        });
                });
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'kepalabidang.pengaduan.index',
            compact('user', 'pengaduans', 'search', 'jenisPengajuan')
        );
    }

    //Menampilkan detail pengaduan beserta penanganan.
    public function show(Pengaduan $pengaduan)
    {
        $this->authorizePengaduan($pengaduan);
        $pengaduan->load(['masyarakat', 'kategori', 'bidang', 'penanganan.petugas']);
        return view('kepalabidang.pengaduan.show', compact('pengaduan'));
    }


    //Memastikan pengaduan berada pada bidang Admin yang login.
    private function authorizePengaduan(Pengaduan $pengaduan)
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        if ($user->role !== 'KepalaBidang') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if ((int) $pengaduan->bidang_id !== (int) $user->bidang_id) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan bidang lain.');
        }
    }
}
