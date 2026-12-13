<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    protected $table = 'pemains';

    protected $fillable = [
        'tim_id',
        'nama_lengkap',
        'nickname',
        'posisi',
        'tanggal_lahir',
    ];

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }
}
