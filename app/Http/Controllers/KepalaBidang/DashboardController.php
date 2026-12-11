<?php

namespace App\Http\Controllers\KepalaBidang;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bidangId = $user->bidang_id;

        $tahun = now()->year;
        $bulanSekarang = now()->month;

        /*
        |--------------------------------------------------------------------------
        | TOTAL KATEGORI
        |--------------------------------------------------------------------------
        | Menghitung jumlah kategori aktif yang dimiliki bidang admin yang login.
        */
        $totalKategori = Kategori::where('bidang_id', $bidangId)
            ->where('status', 'aktif')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | QUERY PENGADUAN
        |--------------------------------------------------------------------------
        | Semua data pengaduan dibatasi berdasarkan bidang admin yang login.
        */
        $query = Pengaduan::where('bidang_id', $bidangId);

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGADUAN
        |--------------------------------------------------------------------------
        */
        $totalPengaduan = (clone $query)->count();

        $diajukan = (clone $query)
            ->where('status', 'diajukan')
            ->count();

        $menunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $menungguPenanganan = (clone $query)
            ->where('status', 'menunggu_penanganan')
            ->count();

        $diproses = (clone $query)
            ->where('status', 'diproses')
            ->count();

        $selesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        $ditolak = (clone $query)
            ->where('status', 'ditolak')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 5 PENGADUAN TERBARU
        |--------------------------------------------------------------------------
        | Hanya menampilkan pengaduan dari bidang admin yang sedang login.
        */
        $pengaduanTerbaru = (clone $query)
            ->with([
                'masyarakat',
                'kategori'
            ])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PENGADUAN BULANAN
        |--------------------------------------------------------------------------
        | Data hanya untuk tahun berjalan dan sampai bulan sekarang.
        */
        $laporanBulanan = (clone $query)
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', '<=', $bulanSekarang)
            ->get()
            ->groupBy(function ($pengaduan) {
                return Carbon::parse($pengaduan->created_at)->month;
            });

        /*
        |--------------------------------------------------------------------------
        | NAMA BULAN
        |--------------------------------------------------------------------------
        */
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $grafikBulananLabels = [];
        $grafikBulananData = [];

        for ($i = 1; $i <= $bulanSekarang; $i++) {
            $grafikBulananLabels[] = $namaBulan[$i];

            $grafikBulananData[] = $laporanBulanan
                ->get($i, collect())
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | PENGADUAN BERDASARKAN KATEGORI
        |--------------------------------------------------------------------------
        | Menampilkan kategori pengaduan pada bulan berjalan.
        */
        $laporanKategori = (clone $query)
            ->with('kategori')
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulanSekarang)
            ->get()
            ->groupBy('kategori_id');

        $kategoriLabels = [];
        $kategoriData = [];

        foreach ($laporanKategori as $laporan) {
            $kategoriLabels[] = $laporan->first()->kategori->nama_layanan
                ?? 'Tidak Berkategori';

            $kategoriData[] = $laporan->count();
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */
        return view('kepalabidang.dashboard', compact(
            'user',

            // Statistik
            'totalPengaduan',
            'totalKategori',
            'diajukan',
            'menunggu',
            'menungguPenanganan',
            'diproses',
            'selesai',
            'ditolak',

            // Pengaduan terbaru
            'pengaduanTerbaru',

            // Grafik bulanan
            'grafikBulananLabels',
            'grafikBulananData',

            // Grafik kategori
            'kategoriLabels',
            'kategoriData'
        ));
    }
}