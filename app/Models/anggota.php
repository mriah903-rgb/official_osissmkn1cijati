<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [

        'nama',
        'kelas',
        'jabatan',
        'no_hp',
        'user_id',
    ];

    public function pengguna()
    {
        return $this->belongsTo(pengguna::class, 'user_id');
    }
}