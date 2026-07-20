<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pusat_informasi extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $table = 'pusat_informasi';
    protected $fillable = [
        'judul',
        'isi_informasi',
        'tanggal',
        'foto',
        'video',
        'kategori',
    ];
}
