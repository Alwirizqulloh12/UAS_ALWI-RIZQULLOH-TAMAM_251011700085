<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemainController extends Controller
{
    public function index()
    {
        $pemains = Pemain::with('tim')
            ->latest()
            ->get();

        return view('pemain.index', compact('pemains'));
    }

    public function create()
    {
        $tims = Tim::orderBy('nama_tim')->get();

        return view('pemain.create', compact('tims'));
    }

    public function store(Request $request)
    {
        Pemain::create($this->validasi($request));

        return redirect()->route('pemain.index')
            ->with('success', 'Pemain berhasil ditambahkan.');
    }

    public function edit(Pemain $pemain)
    {
        $tims = Tim::orderBy('nama_tim')->get();

        return view('pemain.edit', compact('pemain', 'tims'));
    }

    public function update(Request $request, Pemain $pemain)
    {
        $pemain->update($this->validasi($request, $pemain));

        return redirect()->route('pemain.index')
            ->with('success', 'Data pemain berhasil diperbarui.');
    }

    public function destroy(Pemain $pemain)
    {
        $pemain->delete();

        return redirect()->route('pemain.index')
            ->with('success', 'Pemain berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pemain $pemain = null): array
    {
        $nickUnik = Rule::unique('pemains', 'nickname');
        if ($pemain) {
            $nickUnik->ignore($pemain->id);
        }

        return $request->validate([
            'tim_id' => 'required|exists:tims,id',
            'nama_lengkap' => 'required|string|max:255',
            'nickname' => ['required', 'string', 'max:255', $nickUnik],
            'posisi' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date|before:today',
        ]);
    }
}
