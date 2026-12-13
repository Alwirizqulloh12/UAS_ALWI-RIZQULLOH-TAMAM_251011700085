<?php

namespace App\Http\Controllers;

use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimController extends Controller
{
    private const GAMES = ['Mobile Legends', 'PUBG Mobile', 'Free Fire'];

    public function index()
    {
        $tims = Tim::withCount('pemains')
            ->latest()
            ->get();

        return view('tim.index', compact('tims'));
    }

    public function create()
    {
        return view('tim.create');
    }

    public function store(Request $request)
    {
        Tim::create($this->validasi($request));

        return redirect()->route('tim.index')
            ->with('success', 'Tim berhasil ditambahkan.');
    }

    public function edit(Tim $tim)
    {
        return view('tim.edit', compact('tim'));
    }

    public function update(Request $request, Tim $tim)
    {
        $tim->update($this->validasi($request, $tim));

        return redirect()->route('tim.index')
            ->with('success', 'Data tim berhasil diperbarui.');
    }

    public function destroy(Tim $tim)
    {
        if ($tim->hasRelasi()) {
            return redirect()->route('tim.index')
                ->with('error', 'Tim tidak dapat dihapus karena masih memiliki pemain atau riwayat pertandingan.');
        }

        $tim->delete();

        return redirect()->route('tim.index')
            ->with('success', 'Tim berhasil dihapus.');
    }

    private function validasi(Request $request, ?Tim $tim = null): array
    {
        $namaUnik = Rule::unique('tims', 'nama_tim');
        if ($tim) {
            $namaUnik->ignore($tim->id);
        }

        return $request->validate([
            'nama_tim' => ['required', 'string', 'max:255', $namaUnik],
            'kategori_game' => ['required', Rule::in(self::GAMES)],
            'kota' => 'required|string|max:255',
            'manajer' => 'required|string|max:255',
            'tahun_berdiri' => 'required|integer|digits:4|min:1900|max:' . now()->year,
        ]);
    }
}
