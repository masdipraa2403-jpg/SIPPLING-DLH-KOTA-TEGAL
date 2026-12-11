<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;
    protected $table = 'kategoris';
    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'status',
        'bidang_id',
    ];

    //=============|| Relasi tabel ||=============//

    // Kategori dimiliki oleh satu bidang
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    // Kategori memiliki banyak pengaduan
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }
}