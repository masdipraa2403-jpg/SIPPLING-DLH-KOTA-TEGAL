<?php

namespace App\Services;

use App\Models\Pengaduan;
use App\Models\Penanganan;
use App\Models\User;
use App\Notifications\PengajuanNotification;
use Illuminate\Support\Collection;

class PengajuanNotificationService
{
    /**
     * Notifikasi untuk perubahan status pengajuan.
     */
    public function kirimNotifikasiStatus(
        Pengaduan $pengajuan,
        string $status,
        ?int $aktorId = null
    ): void {
        $pengajuan->loadMissing('masyarakat');

        $jenis = $pengajuan->jenis_pengajuan;
        $kode = $pengajuan->kode_pengajuan;

        $superadmins = User::where('role', 'SuperAdmin')->get();

        $adminBidang = User::where('role', 'AdminBidang')
            ->where('bidang_id', $pengajuan->bidang_id)
            ->get();

        $kepalaBidang = User::where('role', 'KepalaBidang')
            ->where('bidang_id', $pengajuan->bidang_id)
            ->get();

        $penerima = collect();

        switch ($status) {
            case 'diajukan':
                $judul = 'Pengajuan Baru';

                if ($pengajuan->masyarakat) {
                    $penerima->push([
                        'user' => $pengajuan->masyarakat,
                        'judul' => $judul,
                        'pesan' =>
                            'Terima kasih, pengajuan Anda berhasil dikirim dan akan diproses sesuai prosedur yang berlaku, dengan estimasi waktu kurang lebih 7 hari kerja. Silakan pantau status pengaduan atau pengajuan Anda secara berkala melalui sistem SIPLING.',
                    ]);
                }

                $this->tambahkanPenerima(
                    $penerima,
                    $superadmins,
                    $judul,
                    "Pengajuan {$jenis} dengan kode pengajuan {$kode} telah masuk ke sistem SIPLING. Silakan periksa detail pengajuan untuk informasi lebih lanjut."
                );

                $this->tambahkanPenerima(
                    $penerima,
                    $adminBidang,
                    $judul,
                    "Pengajuan {$jenis} dengan kode pengajuan {$kode} telah masuk ke bidang Anda dan menunggu pemeriksaan. Silakan tinjau pengajuan tersebut."
                );

                $this->tambahkanPenerima(
                    $penerima,
                    $kepalaBidang,
                    $judul,
                    "Terdapat pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda. Silakan lihat detail pengajuan untuk memantau prosesnya."
                );

                break;

            case 'menunggu_penanganan':
                $judul = 'Pengajuan Disetujui';

                if ($pengajuan->masyarakat) {
                    $penerima->push([
                        'user' => $pengajuan->masyarakat,
                        'judul' => $judul,
                        'pesan' =>
                            'Selamat, pengajuan Anda telah disetujui dan sedang menunggu penanganan oleh petugas terkait.',
                    ]);
                }

                $this->tambahkanPenerima(
                    $penerima,
                    $superadmins,
                    $judul,
                    "Pengajuan {$jenis} dengan kode pengajuan {$kode} telah disetujui oleh admin bidang dan sedang menunggu penanganan petugas."
                );

                $this->tambahkanPenerima(
                    $penerima,
                    $kepalaBidang,
                    $judul,
                    "Pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda telah disetujui dan sedang menunggu penanganan petugas."
                );

                $petugas = User::where('role', 'Petugas')
                    ->where('bidang_id', $pengajuan->bidang_id)
                    ->get();

                $this->tambahkanPenerima(
                    $penerima,
                    $petugas,
                    $judul,
                    "Terdapat pengajuan {$jenis} dengan kode pengajuan {$kode} baru yang telah disetujui admin bidang dan siap ditangani. Silakan periksa daftar pengajuan."
                );

                break;

            case 'ditolak':
                $judul = 'Pengajuan Ditolak';

                if ($pengajuan->masyarakat) {
                    $penerima->push([
                        'user' => $pengajuan->masyarakat,
                        'judul' => $judul,
                        'pesan' =>
                            "Mohon maaf, pengajuan {$jenis} dengan kode pengajuan {$kode} telah ditolak oleh admin bidang. Silakan periksa detail pengajuan untuk mengetahui informasi lebih lanjut.",
                    ]);
                }

                $this->tambahkanPenerima(
                    $penerima,
                    $superadmins,
                    $judul,
                    "Pengajuan {$jenis} dengan kode pengajuan {$kode} telah ditolak oleh admin bidang. Silakan lihat detail pengajuan untuk informasi lebih lanjut."
                );

                $this->tambahkanPenerima(
                    $penerima,
                    $kepalaBidang,
                    $judul,
                    "Pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda telah ditolak oleh admin bidang."
                );

                break;

            case 'selesai':
                $judul = 'Penanganan Selesai';

                if ($pengajuan->masyarakat) {
                    $penerima->push([
                        'user' => $pengajuan->masyarakat,
                        'judul' => $judul,
                        'pesan' =>
                            "Penanganan pengajuan {$jenis} dengan kode pengajuan {$kode} telah selesai. Silakan buka detail pengajuan untuk melihat hasil penanganan dan bukti yang diberikan petugas.",
                    ]);
                }

                $this->tambahkanPenerima(
                    $penerima,
                    $superadmins,
                    $judul,
                    "Penanganan pengajuan {$jenis} dengan kode pengajuan {$kode} telah selesai dilakukan oleh petugas. Silakan periksa detail pengajuan untuk melihat hasil penanganan."
                );

                $this->tambahkanPenerima(
                    $penerima,
                    $adminBidang,
                    $judul,
                    "Penanganan pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda telah selesai. Silakan periksa hasil penanganan melalui detail pengajuan."
                );

                $this->tambahkanPenerima(
                    $penerima,
                    $kepalaBidang,
                    $judul,
                    "Penanganan pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda telah selesai. Silakan tinjau hasil penanganan melalui sistem SIPLING."
                );

                break;

            default:
                return;
        }

        // Hindari notifikasi kepada pengguna yang melakukan aksi.
        if ($aktorId !== null) {
            $penerima = $penerima->reject(
                fn ($item) => (int) $item['user']->id === $aktorId
            );
        }

        // Hindari penerima ganda.
        $penerima = $penerima->unique(
            fn ($item) => $item['user']->getMorphClass()
                . ':' . $item['user']->id
        );

        foreach ($penerima as $item) {
            $item['user']->notify(
                new PengajuanNotification(
                    $item['judul'],
                    $item['pesan'],
                    $jenis,
                    $kode,
                    $status
                )
            );
        }
    }

    /**
     * Notifikasi setiap kali bukti penanganan baru disimpan
     * dengan status pengajuan diproses.
     */
    public function kirimNotifikasiBukti(Penanganan $penanganan): void
    {
        $penanganan->loadMissing('pengaduan.masyarakat');

        $pengajuan = $penanganan->pengaduan;

        // Status harus sudah diperbarui menjadi diproses
        // sebelum method ini dipanggil.
        if (!$pengajuan || $pengajuan->status !== 'diproses') {
            return;
        }

        $jenis = $pengajuan->jenis_pengajuan;
        $kode = $pengajuan->kode_pengajuan;
        $judul = 'Bukti Penanganan Baru';

        $penerima = collect();

        if ($pengajuan->masyarakat) {
            $penerima->push([
                'user' => $pengajuan->masyarakat,
                'judul' => $judul,
                'pesan' =>
                    "Petugas telah mengirim bukti penanganan untuk pengajuan {$jenis} dengan kode pengajuan {$kode}. Silakan buka detail pengajuan untuk melihat bukti penanganan terbaru.",
            ]);
        }

        $superadmins = User::where('role', 'SuperAdmin')->get();

        $adminBidang = User::where('role', 'AdminBidang')
            ->where('bidang_id', $pengajuan->bidang_id)
            ->get();

        $kepalaBidang = User::where('role', 'KepalaBidang')
            ->where('bidang_id', $pengajuan->bidang_id)
            ->get();

        $this->tambahkanPenerima(
            $penerima,
            $superadmins,
            $judul,
            "Petugas telah mengirim bukti penanganan untuk pengajuan {$jenis} dengan kode pengajuan {$kode}. Silakan periksa detail pengajuan untuk melihat bukti penanganan terbaru."
        );

        $this->tambahkanPenerima(
            $penerima,
            $adminBidang,
            $judul,
            "Petugas telah mengirim bukti penanganan untuk pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda. Silakan periksa detail penanganan."
        );

        $this->tambahkanPenerima(
            $penerima,
            $kepalaBidang,
            $judul,
            "Petugas telah mengirim bukti penanganan untuk pengajuan {$jenis} dengan kode pengajuan {$kode} pada bidang Anda. Silakan lihat detail untuk memantau perkembangan penanganannya."
        );

        // Petugas yang mengirim bukti tidak menerima notifikasi sendiri.
        $penerima = $penerima->reject(
            fn ($item) =>
                (int) $item['user']->id === (int) $penanganan->petugas_id
        );

        $penerima = $penerima->unique(
            fn ($item) => $item['user']->getMorphClass()
                . ':' . $item['user']->id
        );

        foreach ($penerima as $item) {
            $item['user']->notify(
                new PengajuanNotification(
                    $item['judul'],
                    $item['pesan'],
                    $jenis,
                    $kode,
                    'diproses'
                )
            );
        }
    }

    /**
     * Membantu memasukkan beberapa penerima dengan pesan yang sama.
     */
    private function tambahkanPenerima(
        Collection $daftar,
        Collection $users,
        string $judul,
        string $pesan
    ): void {
        foreach ($users as $user) {
            $daftar->push([
                'user' => $user,
                'judul' => $judul,
                'pesan' => $pesan,
            ]);
        }
    }
}