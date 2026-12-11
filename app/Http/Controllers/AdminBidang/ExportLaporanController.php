<?php

namespace App\Http\Controllers\AdminBidang;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExportLaporanController extends Controller
{
    public function index(Request $request)
    {
        $pengaduans = collect();

        $bidangId = Auth::user()->bidang_id;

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
            ->where('bidang_id', $bidangId)
            ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
            ->latest()
            ->get();
        }

        return view('admin-bidang.export.index', compact('pengaduans'));
    }

    public function excel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $bidangId = Auth::user()->bidang_id;

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PengaduanExport(
                $request->tanggal_mulai,
                $request->tanggal_akhir,
                $bidangId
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

        $bidangId = Auth::user()->bidang_id;

        $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
        $tanggalAkhir = Carbon::parse($request->tanggal_akhir)->endOfDay();

        $pengaduans = Pengaduan::with([
            'masyarakat',
            'kategori',
            'bidang',
            'penanganan.petugas'
        ])
        ->where('bidang_id', $bidangId)
        ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
        ->latest()
        ->get();

        $pdf = Pdf::loadView(
            'admin-bidang.export.pdf',
            compact('pengaduans')
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengaduan-sipling.pdf');
    }
}