<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izins';

    protected $fillable = [
        'nama',
        'nip',
        'alasan',
        'tanggal',
        'jam_keluar',
        'jam_kembali'
    ];
}