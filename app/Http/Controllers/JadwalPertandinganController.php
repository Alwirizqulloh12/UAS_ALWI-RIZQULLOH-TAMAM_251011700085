<?php

namespace App\Http\Controllers;

use App\Models\JadwalPertandingan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalPertandinganController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPertandingan::latest()
            ->get();

        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_event' => 'required|unique:jadwal_pertandingans,id_event',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_event' => 'required|string|max:255',
            'kategori_game' => 'required|in:Mobile Legends,PUBG Mobile,Free Fire',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        $gambar = $request->file('gambar')->store('jadwal', 'public');

        JadwalPertandingan::create([
            'id_event' => $request->id_event,
            'gambar' => $gambar,
            'nama_event' => $request->nama_event,
            'kategori_game' => $request->kategori_game,
            'tanggal' => $request->tanggal,
            'tempat' => $request->tempat,
            'penanggung_jawab' => $request->penanggung_jawab,
        ]);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal pertandingan berhasil ditambahkan.');
    }

    public function show(JadwalPertandingan $jadwalPertandingan)
    {
        return view('jadwal.show', compact('jadwalPertandingan'));
    }

    public function edit(JadwalPertandingan $jadwalPertandingan)
    {
        return view('jadwal.edit', compact('jadwalPertandingan'));
    }

    public function update(Request $request, JadwalPertandingan $jadwalPertandingan)
    {
        $request->validate([
            'id_event' => 'required|unique:jadwal_pertandingans,id_event,' . $jadwalPertandingan->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_event' => 'required|string|max:255',
            'kategori_game' => 'required|in:Mobile Legends,PUBG Mobile,Free Fire',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        $data = $request->only([
            'id_event',
            'nama_event',
            'kategori_game',
            'tanggal',
            'tempat',
            'penanggung_jawab',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('jadwal', 'public');
        }

        $jadwalPertandingan->update($data);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalPertandingan $jadwalPertandingan)
    {
        if ($jadwalPertandingan->gambar) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($jadwalPertandingan->gambar);
        }

        $jadwalPertandingan->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function exportPdf()
    {
        $jadwals = JadwalPertandingan::latest()->get();

        $pdf = Pdf::loadView('jadwal.pdf', compact('jadwals'));

        return $pdf->download('data-jadwal-pertandingan.pdf');
    }
}
