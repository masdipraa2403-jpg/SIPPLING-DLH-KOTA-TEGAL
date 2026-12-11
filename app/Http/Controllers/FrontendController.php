<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Galery;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $bidangs = Bidang::orderBy('nama_bidang', 'asc')->get();

        $statistics = [
            'total' => Pengaduan::count(),
            'submitted' => Pengaduan::where('status', 'menunggu_penanganan')->count(),
            'processing' => Pengaduan::where('status', 'diproses')->count(),
            'completed' => Pengaduan::where('status', 'selesai')->count(),
            'bidangs' => Bidang::count(),
        ];

        $galeris = Galery::latest()
        ->take(3)
        ->get();

        return view('frontend.home', compact('bidangs', 'statistics', 'galeris'));
    }

    public function pelayanan()
    {
        $bidangs = Bidang::with('kategoris')
            ->orderBy('nama_bidang', 'asc')
            ->get();

        return view('frontend.pelayanan', compact('bidangs'));
    }

    public function tentang()
    {
        return view('frontend.tentang');
    }

    public function caraKerja()
    {
        return view('frontend.cara-kerja');
    }

    public function galeri()
    {
        $galeris = Galery::latest('id')
        ->take(4)
        ->get();

        return view('frontend.galeri', compact('galeris'));
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }
}