<?php

namespace App\Http\Controllers;

use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HasilController extends Controller
{
    public function index()
    {
        $hasils = HasilPertandingan::with(['jadwal', 'timA', 'timB'])
            ->latest()
            ->get();

        return view('hasil.index', compact('hasils'));
    }

    public function create()
    {
        return view('hasil.create', $this->dataPilihan());
    }

    public function store(Request $request)
    {
        HasilPertandingan::create($this->validasi($request));

        return redirect()->route('hasil.index')
            ->with('success', 'Hasil pertandingan berhasil disimpan.');
    }

    public function edit(HasilPertandingan $hasil)
    {
        return view('hasil.edit', array_merge(['hasil' => $hasil], $this->dataPilihan()));
    }

    public function update(Request $request, HasilPertandingan $hasil)
    {
        $hasil->update($this->validasi($request, $hasil));

        return redirect()->route('hasil.index')
            ->with('success', 'Hasil pertandingan berhasil diperbarui.');
    }

    public function destroy(HasilPertandingan $hasil)
    {
        $hasil->delete();

        return redirect()->route('hasil.index')
            ->with('success', 'Hasil pertandingan berhasil dihapus.');
    }

    private function dataPilihan(): array
    {
        return [
            'jadwals' => JadwalPertandingan::orderBy('tanggal', 'desc')->get(),
            'tims' => Tim::orderBy('nama_tim')->get(),
        ];
    }

    private function validasi(Request $request, ?HasilPertandingan $hasil = null): array
    {
        $jadwalUnik = Rule::unique('hasil_pertandingans', 'jadwal_pertandingan_id');
        if ($hasil) {
            $jadwalUnik->ignore($hasil->id);
        }

        return $request->validate([
            'jadwal_pertandingan_id' => ['required', 'exists:jadwal_pertandingans,id', $jadwalUnik],
            'tim_a_id' => 'required|exists:tims,id|different:tim_b_id',
            'tim_b_id' => 'required|exists:tims,id',
            'skor_tim_a' => 'required|integer|min:0',
            'skor_tim_b' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:500',
        ], [
            'jadwal_pertandingan_id.unique' => 'Pertandingan ini sudah memiliki hasil.',
            'tim_a_id.different' => 'Tim A dan Tim B harus berbeda.',
        ]);
    }
}
