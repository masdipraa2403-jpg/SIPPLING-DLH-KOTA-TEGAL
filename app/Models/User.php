<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
    'nama',
    'alamat',
    'email',
    'no_hp',
    'role',
    'bidang_id',
    'status',
    'password',
];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    //=============|| Relasi tabel ||=============//

    // User memiliki bidang
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    // User memiliki satu profil
    public function profil()
    {
        return $this->hasOne(Profil::class);
    }

    // User sebagai masyarakat memiliki banyak pengaduan
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'masyarakat_id');
    }

    // User sebagai petugas memiliki banyak penanganan
    public function penanganan()
    {
        return $this->hasMany(Penanganan::class, 'petugas_id');
    }
}