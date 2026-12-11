<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;
    protected $table = 'bidangs';
    protected $fillable = [
        'nama_bidang',
        'deskripsi_bidang',
    ];

    //=============|| Relasi tabel ||=============//

    // Satu bidang memiliki banyak user
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Satu bidang memiliki banyak kategori
    public function kategoris()
    {
        return $this->hasMany(Kategori::class);
    }

    // Satu bidang memiliki banyak pengaduan
    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class);
    }
}