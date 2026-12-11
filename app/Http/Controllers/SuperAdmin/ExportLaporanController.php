<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Exports\PengaduanExport;
use App\Models\Pengaduan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportLaporanController extends Controller
{
    public function index(Request $request)
    {
        $pengaduans = collect();

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            ]);

            $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
            $tanggalAkhir = Carbon::parse($request->tanggal_akhir)->endOfDay();

            $pengaduans = Pengaduan::with([
                'masyarakat',
                'kategori',
                'bidang',
                'penanganan.petugas'
            ])
            ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
            ->latest()
            ->get();
        }

        return view('superadmin.export.index', compact('pengaduans'));
    }

    public function excel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        return Excel::download(
            new PengaduanExport(
                $request->tanggal_mulai,
                $request->tanggal_akhir
            ),
            'laporan-pengaduan-sipling.xlsx'
        );
    }

    public function pdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
        $tanggalAkhir = Carbon::parse($request->tanggal_akhir)->endOfDay();

        $pengaduans = Pengaduan::with([
            'masyarakat',
            'kategori',
            'bidang',
            'penanganan.petugas'
        ])
        ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
        ->latest()
        ->get();

        $pdf = Pdf::loadView(
            'superadmin.export.pdf',
            compact('pengaduans')
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengaduan-sipling.pdf');
    }
}