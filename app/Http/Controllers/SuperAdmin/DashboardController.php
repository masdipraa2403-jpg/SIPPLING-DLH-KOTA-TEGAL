<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Bidang;
use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\Penanganan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Dashboard Super Admin
    public function index(Request $request)
    {
        // ==========================================
        // FILTER TAHUN
        // ==========================================
        $tahun = (int) $request->get('tahun', now()->year);

        // ==========================================
        // STATISTIK PENGGUNA
        // Tidak mengikuti filter tahun
        // ==========================================
        $totalUsers        = User::count();
        $totalMasyarakat   = User::where('role', 'Masyarakat')->count();
        $totalPetugas      = User::where('role', 'Petugas')->count();
        $totalKepalaBidang = User::where('role', 'KepalaBidang')->count();
        $totalAdminBidang  = User::where('role', 'AdminBidang')->count();

        // ==========================================
        // STATISTIK MASTER DATA
        // Tidak mengikuti filter tahun
        // ==========================================
        $totalBidang   = Bidang::count();
        $totalKategori = Kategori::count();

        // ==========================================
        // STATISTIK PENGADUAN
        // Mengikuti filter tahun
        // ==========================================
        $totalPengaduan = Pengaduan::whereYear('created_at', $tahun)
            ->count();

        $totalPenanganan = Penanganan::whereYear('created_at', $tahun)
            ->count();

        // ==========================================
        // DATA PENGADUAN BERDASARKAN STATUS
        // Mengikuti filter tahun
        // ==========================================

        $pengaduanDiajukan = Pengaduan::where('status', 'diajukan')
            ->whereYear('created_at', $tahun)
            ->count();

        $pengaduanMenungguPenanganan = Pengaduan::where(
            'status',
            'menunggu_penanganan'
        )
            ->whereYear('created_at', $tahun)
            ->count();

        $pengaduanDiproses = Pengaduan::where('status', 'diproses')
            ->whereYear('created_at', $tahun)
            ->count();

        $pengaduanSelesai = Pengaduan::where('status', 'selesai')
            ->whereYear('created_at', $tahun)
            ->count();

        $pengaduanDitolak = Pengaduan::where('status', 'ditolak')
            ->whereYear('created_at', $tahun)
            ->count();

        // ==========================================
        // DATA GRAFIK STATUS PENGADUAN
        // ==========================================

        $statusPengaduan = [
            'diajukan' => $pengaduanDiajukan,
            'menunggu_penanganan' => $pengaduanMenungguPenanganan,
            'diproses' => $pengaduanDiproses,
            'selesai' => $pengaduanSelesai,
            'ditolak' => $pengaduanDitolak,
        ];

        // ==========================================
        // DAFTAR TAHUN UNTUK FILTER
        // ==========================================

        $tahunSekarang = now()->year;

        $tahunTersedia = Pengaduan::selectRaw(
            'YEAR(created_at) as tahun'
        )
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        // Pastikan tahun sekarang selalu tersedia
        if (!$tahunTersedia->contains($tahunSekarang)) {
            $tahunTersedia->prepend($tahunSekarang);
        }

        // ==========================================
        // PENGADUAN TERBARU
        // Mengikuti filter tahun
        // ==========================================

        $pengaduanTerbaru = Pengaduan::with([
            'masyarakat',
            'kategori',
            'bidang'
        ])
            ->whereYear('created_at', $tahun)
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // PENGADUAN PER BIDANG
        // Mengikuti filter tahun
        // ==========================================

        $pengaduanPerBidang = Bidang::withCount([
            'pengaduans' => function ($query) use ($tahun) {
                $query->whereYear('created_at', $tahun);
            }
        ])
            ->orderByDesc('pengaduans_count')
            ->get();

        // ==========================================
        // DATA GRAFIK PENGADUAN PER BIDANG
        // ==========================================

        $bidangLabels = $pengaduanPerBidang->pluck('nama_bidang');

        $bidangData = $pengaduanPerBidang->pluck(
            'pengaduans_count'
        );

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view(
            'superadmin.dashboard',
            compact(
                // Filter
                'tahun',
                'tahunTersedia',

                // Statistik pengguna
                'totalUsers',
                'totalMasyarakat',
                'totalPetugas',
                'totalKepalaBidang',
                'totalAdminBidang',

                // Statistik master data
                'totalBidang',
                'totalKategori',

                // Statistik pengaduan
                'totalPengaduan',
                'totalPenanganan',

                // Status pengaduan
                'statusPengaduan',
                'pengaduanDiajukan',
                'pengaduanMenungguPenanganan',
                'pengaduanDiproses',
                'pengaduanSelesai',
                'pengaduanDitolak',

                // Pengaduan terbaru
                'pengaduanTerbaru',

                // Pengaduan per bidang
                'pengaduanPerBidang',
                'bidangLabels',
                'bidangData'
            )
        );
    }
}