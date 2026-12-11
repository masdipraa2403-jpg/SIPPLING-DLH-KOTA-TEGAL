<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\PengajuanNotificationService;

class PengaduanController extends Controller
{
    /**
     * Menampilkan formulir pengajuan.
     */
    public function create()
    {
        $kategoris = Kategori::with('bidang')
            ->where('status', 'aktif')
            ->orderBy('nama_layanan')
            ->get();

        $user = Auth::user();

        return view(
            'masyarakat.pengaduan.create',
            compact('kategoris', 'user')
        );
    }

    /**
     * Menyimpan pengaduan atau permohonan layanan.
     */
    public function store(Request $request)
    {
        // Validasi data utama.
        $request->validate([
            'jenis_pengajuan' => 'required|in:pengaduan,permohonan',
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:5000',
            'lokasi' => 'required|string|max:255',
        ]);

        
        $aturanBerkas = 'file|mimes:jpg,jpeg,png,pdf|max:10240';

        // Validasi berkas berdasarkan jenis pengajuan.
        if ($request->jenis_pengajuan === 'pengaduan') {
            $request->validate([
                // Bukti pengaduan: wajib 1–3 file.
                'file_pengaduan' => 'required|array|min:1|max:3',
                'file_pengaduan.*' => $aturanBerkas,

                // Surat pendukung: opsional, maksimal 1 file.
                'surat_pendukung' => 'nullable|' . $aturanBerkas,
            ], [
                'file_pengaduan.required' =>
                    'Silakan unggah minimal satu bukti pengaduan.',
                'file_pengaduan.min' =>
                    'Bukti pengaduan minimal 1 file.',
                'file_pengaduan.max' =>
                    'Bukti pengaduan maksimal 3 file.',
                'file_pengaduan.*.mimes' =>
                    'Bukti pengaduan harus berupa JPG, JPEG, PNG, atau PDF.',
                'file_pengaduan.*.max' =>
                    'Ukuran setiap file maksimal 10 MB.',
                'surat_pendukung.mimes' =>
                    'Surat pendukung harus berupa JPG, JPEG, PNG, atau PDF.',
                'surat_pendukung.max' =>
                    'Ukuran surat pendukung maksimal 10 MB.',
            ]);
        } else {
            $request->validate([
                // Dokumen persyaratan: wajib 1–3 file.
                'dokumen_persyaratan' => 'required|array|min:1|max:3',
                'dokumen_persyaratan.*' => $aturanBerkas,

                // Dokumen pendukung: opsional, maksimal 3 file.
                'dokumen_pendukung' => 'nullable|array|max:3',
                'dokumen_pendukung.*' => $aturanBerkas,
            ], [
                'dokumen_persyaratan.required' =>
                    'Silakan unggah minimal satu dokumen persyaratan.',
                'dokumen_persyaratan.min' =>
                    'Dokumen persyaratan minimal 1 file.',
                'dokumen_persyaratan.max' =>
                    'Dokumen persyaratan maksimal 3 file.',
                'dokumen_persyaratan.*.mimes' =>
                    'Dokumen persyaratan harus berupa JPG, JPEG, PNG, atau PDF.',
                'dokumen_persyaratan.*.max' =>
                    'Ukuran setiap dokumen persyaratan maksimal 10 MB.',
                'dokumen_pendukung.max' =>
                    'Dokumen pendukung maksimal 3 file.',
                'dokumen_pendukung.*.mimes' =>
                    'Dokumen pendukung harus berupa JPG, JPEG, PNG, atau PDF.',
                'dokumen_pendukung.*.max' =>
                    'Ukuran setiap dokumen pendukung maksimal 10 MB.',
            ]);
        }

        // Simpan beberapa berkas dan kumpulkan lokasi penyimpanannya.
        $simpanBerkas = function ($files, string $folder) {
            $paths = [];

            foreach (($files ?? []) as $file) {
                if ($file && $file->isValid()) {
                    $paths[] = $file->store($folder, 'public');
                }
            }

            return $paths;
        };

        $daftarFile = [];

        if ($request->jenis_pengajuan === 'pengaduan') {
            $daftarFile['bukti_pengaduan'] = $simpanBerkas(
                $request->file('file_pengaduan', []),
                'pengaduan/bukti'
            );

            $suratPendukung = $request->file('surat_pendukung');

            $daftarFile['surat_pendukung'] = $suratPendukung
                ? [$suratPendukung->store('pengaduan/surat-pendukung', 'public')]
                : [];
        } else {
            $daftarFile['dokumen_persyaratan'] = $simpanBerkas(
                $request->file('dokumen_persyaratan', []),
                'permohonan/persyaratan'
            );

            $daftarFile['dokumen_pendukung'] = $simpanBerkas(
                $request->file('dokumen_pendukung', []),
                'permohonan/pendukung'
            );
        }

        // Ambil kategori beserta bidangnya.
        $kategori = Kategori::with('bidang')
            ->findOrFail($request->kategori_id);

        // Buat kode resi unik.
        do {
            $kodePengajuan = 'SPL-' . now()->format('Ymd') . '-' .
                Str::upper(Str::random(6));
        } while (Pengaduan::where('kode_pengajuan', $kodePengajuan)->exists());

        // Simpan semuanya dalam satu baris tabel pengaduan.
        // Simpan pengajuan.
        $pengajuan = Pengaduan::create([
            'kode_pengajuan' => $kodePengajuan,
            'masyarakat_id' => Auth::id(),
            'kategori_id' => $kategori->id,
            'bidang_id' => $kategori->bidang_id,
            'jenis_pengajuan' => $request->jenis_pengajuan,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'file' => json_encode($daftarFile, JSON_UNESCAPED_SLASHES),
            'status' => 'diajukan',
        ]);

        // Kirim notifikasi pengajuan baru.
        app(PengajuanNotificationService::class)
            ->kirimNotifikasiStatus($pengajuan, 'diajukan');

        $pesan = $request->jenis_pengajuan === 'pengaduan'
            ? "Pengaduan berhasil dikirim. Kode resi Anda: {$kodePengajuan}"
            : "Permohonan layanan berhasil dikirim. Kode resi Anda: {$kodePengajuan}";

        return redirect()
            ->route('masyarakat.pengaduan.index')
            ->with('success', $pesan);
    }

    /**
     * Menampilkan daftar pengajuan milik masyarakat.
     */
    
    public function index()
    {
        $jenisAktif = request('jenis', 'pengaduan');

        // Validasi jenis pengajuan yang dipilih
        if (!in_array($jenisAktif, ['pengaduan', 'permohonan'])) {
            $jenisAktif = 'pengaduan';
        }

        $query = Pengaduan::with([
            'kategori',
            'bidang',
        ])
        ->where('masyarakat_id', Auth::id());

        // Filter berdasarkan jenis pengajuan
        if ($jenisAktif === 'permohonan') {
            $query->where('jenis_pengajuan', 'permohonan');
        } else {
            $query->where(function ($q) {
                $q->where('jenis_pengajuan', 'pengaduan')
                ->orWhereNull('jenis_pengajuan');
            });
        }

        $pengaduans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'masyarakat.pengaduan.index',
            compact('pengaduans', 'jenisAktif')
        );
    }


    /**
     * Menampilkan detail pengajuan.
     */
    public function show(Pengaduan $pengaduan)
    {
        if ((int) $pengaduan->masyarakat_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        $pengaduan->load([
            'kategori',
            'bidang',
            'penanganan.petugas',
        ]);

        return view(
            'masyarakat.pengaduan.show',
            compact('pengaduan')
        );
    }
}