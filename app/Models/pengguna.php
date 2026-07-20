<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\anggota;

class pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'username',
        'password',
        'email',
        'role',
        'status_aktif'
    ];

    public function anggota()
    {
        return $this->hasOne(anggota::class, 'user_id');
    }
}