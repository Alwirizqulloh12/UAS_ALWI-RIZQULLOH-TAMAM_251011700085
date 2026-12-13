<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPertandingan extends Model
{
    protected $fillable = [
        'id_event',
        'gambar',
        'nama_event',
        'kategori_game',
        'tanggal',
        'tempat',
        'penanggung_jawab',
    ];
}