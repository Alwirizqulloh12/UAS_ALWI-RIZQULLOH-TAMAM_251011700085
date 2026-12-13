@extends('layouts.public')
@section('title', $tim->nama_tim . ' - UNPAM ESPORT')
@section('content')
<div class="container py-5" style="max-width: 1000px;">
    <a href="{{ route('public.tim') }}" class="text-warning small">← Kembali ke daftar tim</a>

    <div class="card-gelap mt-3 p-4">
        <span class="badge game-badge mb-3">{{ $tim->kategori_game }}</span>
        <h2 class="fw-bold" style="color:#f2c14e;">{{ $tim->nama_tim }}</h2>
        <table class="table table-dark table-borderless mt-3 mb-0">
            <tr><th style="width: 30%;">Kota</th><td>{{ $tim->kota }}</td></tr>
            <tr><th>Manajer</th><td>{{ $tim->manajer }}</td></tr>
            <tr><th>Tahun Berdiri</th><td>{{ $tim->tahun_berdiri }}</td></tr>
            <tr><th>Jumlah Pemain</th><td>{{ $tim->pemains->count() }}</td></tr>
        </table>
    </div>

    <h4 class="section-title mt-5 mb-3">Daftar Pemain</h4>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead><tr><th>Nickname</th><th>Nama Lengkap</th><th>Posisi</th><th>Tanggal Lahir</th></tr></thead>
            <tbody>
                @forelse($tim->pemains as $p)
                    <tr>
                        <td class="fw-bold"><a href="{{ route('public.pemain.show', $p) }}" class="text-warning">{{ $p->nickname }}</a></td>
                        <td>{{ $p->nama_lengkap }}</td>
                        <td>{{ $p->posisi }}</td>
                        <td>{{ $p->tanggal_lahir }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center muted">Belum ada pemain.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h4 class="section-title mt-5 mb-3">Riwayat Pertandingan</h4>
    <div class="row g-3">
        @forelse($hasil as $h)
            <div class="col-md-6">
                <div class="card-gelap p-3">
                    <p class="info mb-2">{{ $h->jadwal->nama_event }} · {{ $h->jadwal->tanggal }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>{{ $h->timA->nama_tim }}</span>
                        <span class="skor">{{ $h->skor_tim_a }} - {{ $h->skor_tim_b }}</span>
                        <span>{{ $h->timB->nama_tim }}</span>
                    </div>
                    <p class="info mt-2 mb-0">Pemenang: <strong class="text-white">{{ $h->pemenang() }}</strong></p>
                    <a href="{{ route('public.hasil.show', $h) }}" class="small text-warning d-block mt-2">Lihat detail →</a>
                </div>
            </div>
        @empty
            <div class="col-12 muted">Belum ada riwayat pertandingan.</div>
        @endforelse
    </div>
</div>
@endsection
