<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    use HasFactory;
    protected $table = 'profils';
    protected $fillable = [
        'user_id',
        'alamat',
        'foto',
        'nama',
        'profesi',
    ];

    //=============|| Relasi tabel ||=============//

    // Profil dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}