<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Penanganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\PengajuanNotificationService;

class PengaduanController extends Controller
{
    
    public function index(Request $request)
    {
        $user = Auth::user();
        $bidangId = $user->bidang_id;

        // Menentukan tab aktif
        $jenisAktif = $request->input('jenis', 'pengaduan');

        if (!in_array($jenisAktif, ['pengaduan', 'permohonan'])) {
            $jenisAktif = 'pengaduan';
        }

        // Query dasar pengajuan sesuai bidang dan status aktif
        $query = Pengaduan::with([
            'kategori',
            'bidang',
            'masyarakat',
        ])
            ->where('bidang_id', $bidangId)
            ->whereIn('status', [
                'menunggu_penanganan',
                'diproses',
            ])
            ->where('jenis_pengajuan', $jenisAktif);

        // Daftar pengajuan sesuai tab aktif
        $pengaduan = (clone $query)
            ->oldest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan sesuai jenis pengajuan yang dipilih
        $total = (clone $query)->count();

        $menunggu_penanganan = (clone $query)
            ->where('status', 'menunggu_penanganan')
            ->count();

        $diproses = (clone $query)
            ->where('status', 'diproses')
            ->count();

        return view('petugas.pengaduan.index', compact(
            'user',
            'bidangId',
            'jenisAktif',
            'pengaduan',
            'total',
            'menunggu_penanganan',
            'diproses'
        ));
    }

    public function show(Pengaduan $pengaduan)
    {
        abort_unless(
            (int) $pengaduan->bidang_id ===
                (int) Auth::user()->bidang_id
            && in_array(
                $pengaduan->status,
                [
                    'menunggu_penanganan',
                    'diproses',
                    'selesai'
                ],
                true
            ),
            403
        );

        $pengaduan->load([
            'kategori',
            'bidang',
            'masyarakat',
            'penanganan.petugas',
        ]);

        return view('petugas.pengaduan.show', [
            'pengaduan' => $pengaduan,
        ]);
    }

    
    public function kirimBuktiPenanganan(Request $request, Pengaduan $pengaduan)
    {
        abort_unless(
            (int) $pengaduan->bidang_id === (int) Auth::user()->bidang_id
            && in_array(
                $pengaduan->status,
                [
                    'menunggu_penanganan',
                    'diproses'
                ],
                true
            ),
            403
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'in:diproses,selesai',
            ],

            'catatan' => [
                'required',
                'string',
                'max:5000',
            ],

            'file_hasil' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:10240',
            ],

            'berita_acara' => [
                'required_if:status,selesai',
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ], [
            'status.required' =>
                'Status penanganan wajib dipilih.',

            'status.in' =>
                'Status penanganan tidak valid.',

            'catatan.required' =>
                'Catatan penanganan wajib diisi.',

            'catatan.max' =>
                'Catatan maksimal 5000 karakter.',

            'file_hasil.required' =>
                'Bukti penanganan wajib diunggah.',

            'file_hasil.file' =>
                'Berkas bukti penanganan tidak valid.',

            'file_hasil.mimes' =>
                'Bukti harus berupa JPG, JPEG, PNG, WEBP, atau PDF.',

            'file_hasil.max' =>
                'Ukuran bukti penanganan maksimal 10 MB.',

            'berita_acara.required_if' =>
                'Berita acara wajib diunggah jika status penanganan selesai.',

            'berita_acara.file' =>
                'Berkas berita acara tidak valid.',

            'berita_acara.mimes' =>
                'Berita acara harus berupa file PDF.',

            'berita_acara.max' =>
                'Ukuran berita acara maksimal 10 MB.',
        ]);

        // Simpan bukti penanganan
        $fileHasil = $request->file('file_hasil')
            ->store('penanganan', 'public');

        // Simpan berita acara jika status selesai
        $beritaAcara = null;

        if ($validated['status'] === 'selesai') {
            $beritaAcara = $request->file('berita_acara')
                ->store('berita-acara', 'public');
        }

        // Simpan hasil penanganan.
        $penanganan = Penanganan::create([
            'pengaduan_id' => $pengaduan->id,
            'petugas_id'   => Auth::id(),
            'catatan'      => $validated['catatan'],
            'file_hasil'   => $fileHasil,
            'berita_acara' => $beritaAcara,
        ]);

        // Perbarui status pengajuan.
        $pengaduan->update([
            'status' => $validated['status'],
        ]);

        $notificationService = app(PengajuanNotificationService::class);

        if ($validated['status'] === 'diproses') {
            // Notifikasi bukti penanganan baru.
            $notificationService->kirimNotifikasiBukti($penanganan);
        } elseif ($validated['status'] === 'selesai') {
            // Notifikasi penanganan selesai.
            $notificationService->kirimNotifikasiStatus(
                $pengaduan,
                'selesai',
                Auth::id()
            );
        }

        return redirect()
            ->route('petugas.pengaduan.show', $pengaduan)
            ->with(
                'success',
                'Bukti penanganan'
                . ($validated['status'] === 'selesai'
                    ? ' dan berita acara'
                    : '')
                . ' berhasil dikirim.'
            );
    }

    public function riwayat(Request $request)
    {
        $bidangId = Auth::user()->bidang_id;

        // Menentukan tab aktif
        $jenisAktif = $request->input('jenis', 'pengaduan');

        if (!in_array($jenisAktif, ['pengaduan', 'permohonan'])) {
            $jenisAktif = 'pengaduan';
        }

        // Query dasar pengajuan sesuai bidang dan status aktif
        $query = Pengaduan::with([
            'kategori',
            'bidang',
            'masyarakat',
        ])
            ->where('bidang_id', $bidangId)
            ->whereIn('status', [
                'selesai',
            ])
            ->where('jenis_pengajuan', $jenisAktif);

        // Daftar pengajuan sesuai tab aktif
        $pengaduan = (clone $query)
            ->oldest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan sesuai jenis pengajuan yang dipilih
        $total = (clone $query)->count();
        $selesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        return view('petugas.pengaduan.riwayat', compact(
            'bidangId',
            'jenisAktif',
            'pengaduan',
            'total',
            'selesai',
        ));
    }
}