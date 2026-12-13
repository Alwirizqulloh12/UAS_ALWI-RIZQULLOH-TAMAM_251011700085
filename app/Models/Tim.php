<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tim extends Model
{
    protected $table = 'tims';

    protected $fillable = [
        'nama_tim',
        'kategori_game',
        'kota',
        'manajer',
        'tahun_berdiri',
    ];

    public function pemains()
    {
        return $this->hasMany(Pemain::class, 'tim_id');
    }

    // Tim dianggap punya relasi jika masih punya pemain atau pernah tercatat di hasil pertandingan
    public function hasRelasi(): bool
    {
        return $this->pemains()->exists()
            || HasilPertandingan::where('tim_a_id', $this->id)
                ->orWhere('tim_b_id', $this->id)
                ->exists();
    }
}
