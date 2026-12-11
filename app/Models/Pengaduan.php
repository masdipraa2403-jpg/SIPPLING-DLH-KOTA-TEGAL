<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;
    protected $table = 'pengaduans';
    protected $fillable = [
        'kode_pengajuan',
        'masyarakat_id',
        'kategori_id',
        'bidang_id',
        'jenis_pengajuan',
        'judul',
        'deskripsi',
        'lokasi',
        'file',
        'status',
        'alasan_penolakan'
    ];

    //=============|| Relasi tabel ||=============//
    
    // Pengaduan dibuat oleh satu masyarakat
    public function masyarakat()
    {
        return $this->belongsTo(User::class, 'masyarakat_id');
    }

    // Pengaduan memiliki satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Pengaduan ditujukan kepada satu bidang
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    // Pengaduan memiliki banyak penanganan
    public function penanganan()
    {
        return $this->hasMany(Penanganan::class);
    }
}