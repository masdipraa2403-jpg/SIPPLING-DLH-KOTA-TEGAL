<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penanganan extends Model
{
    use HasFactory;
    protected $table = 'penanganans';
    protected $fillable = [
        'pengaduan_id',
        'petugas_id',
        'catatan',
        'file_hasil',
        'berita_acara'
    ];

    //=============|| Relasi tabel ||=============//

    // Penanganan milik satu pengaduan
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    // Penanganan dilakukan oleh satu petugas
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}