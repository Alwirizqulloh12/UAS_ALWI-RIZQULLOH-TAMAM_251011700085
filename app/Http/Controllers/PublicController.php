<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use App\Models\Pemain;
use App\Models\Tim;

class PublicController extends Controller
{
    public function beranda()
    {
        $jadwalMendatang = JadwalPertandingan::whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        $beritaTerbaru = Berita::latest('tanggal_terbit')->take(3)->get();

        $hasilTerbaru = HasilPertandingan::with(['jadwal', 'timA', 'timB'])
            ->latest()
            ->take(3)
            ->get();

        return view('public.beranda', compact('jadwalMendatang', 'beritaTerbaru', 'hasilTerbaru'));
    }

    public function jadwal()
    {
        $jadwals = JadwalPertandingan::latest()->get();

        return view('public.jadwal', compact('jadwals'));
    }

    public function jadwalShow(JadwalPertandingan $jadwalPertandingan)
    {
        return view('public.jadwal-show', compact('jadwalPertandingan'));
    }

    public function timShow(Tim $tim)
    {
        $tim->load('pemains');

        $hasil = HasilPertandingan::with(['jadwal', 'timA', 'timB'])
            ->where('tim_a_id', $tim->id)
            ->orWhere('tim_b_id', $tim->id)
            ->latest()
            ->get();

        return view('public.tim-show', compact('tim', 'hasil'));
    }

    public function hasilShow(HasilPertandingan $hasil)
    {
        $hasil->load(['jadwal', 'timA', 'timB']);

        return view('public.hasil-show', compact('hasil'));
    }

    public function pemainShow(Pemain $pemain)
    {
        $pemain->load('tim');
        $usia = \Carbon\Carbon::parse($pemain->tanggal_lahir)->age;

        return view('public.pemain-show', compact('pemain', 'usia'));
    }

    public function beritaIndex()
    {
        $beritas = Berita::latest('tanggal_terbit')->get();

        return view('public.berita.index', compact('beritas'));
    }

    public function beritaShow(Berita $berita)
    {
        return view('public.berita.show', compact('berita'));
    }

    public function tim()
    {
        $tims = Tim::with('pemains')->orderBy('nama_tim')->get();

        return view('public.tim', compact('tims'));
    }
}
