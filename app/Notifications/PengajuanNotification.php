<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengajuanNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $judul,
        public string $pesan,
        public string $jenisPengajuan,
        public string $kodePengajuan,
        public string $status,
        public ?string $url = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'jenis_pengajuan' => $this->jenisPengajuan,
            'kode_pengajuan' => $this->kodePengajuan,
            'status' => $this->status,
            'url' => $this->url,
        ];
    }
}
