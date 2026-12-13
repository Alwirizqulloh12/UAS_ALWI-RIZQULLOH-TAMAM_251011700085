<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPertandingan extends Model
{
    protected $table = 'hasil_pertandingans';

    protected $fillable = [
        'jadwal_pertandingan_id',
        'tim_a_id',
        'tim_b_id',
        'skor_tim_a',
        'skor_tim_b',
        'catatan',
    ];

    protected $casts = [
        'skor_tim_a' => 'integer',
        'skor_tim_b' => 'integer',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalPertandingan::class, 'jadwal_pertandingan_id');
    }

    public function timA()
    {
        return $this->belongsTo(Tim::class, 'tim_a_id');
    }

    public function timB()
    {
        return $this->belongsTo(Tim::class, 'tim_b_id');
    }

    public function pemenang(): string
    {
        if ($this->skor_tim_a === $this->skor_tim_b) {
            return 'Seri';
        }

        return $this->skor_tim_a > $this->skor_tim_b
            ? $this->timA->nama_tim
            : $this->timB->nama_tim;
    }
}
