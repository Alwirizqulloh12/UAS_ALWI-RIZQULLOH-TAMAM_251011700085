@extends('layouts.public')
@section('title', 'Hasil ' . $hasil->timA->nama_tim . ' vs ' . $hasil->timB->nama_tim . ' - UNPAM ESPORT')
@section('content')
<div class="container py-5" style="max-width: 900px;">
    <a href="{{ route('public.beranda') }}" class="text-warning small">← Kembali ke beranda</a>

    <div class="card-gelap mt-3 p-4 text-center">
        <span class="badge game-badge mb-3">{{ $hasil->jadwal->kategori_game }}</span>
        <h4 class="mb-4" style="color:#f2c14e;">{{ $hasil->jadwal->nama_event }}</h4>

        <div class="d-flex justify-content-around align-items-center flex-wrap gap-3">
            <div>
                <h5 class="mb-0">{{ $hasil->timA->nama_tim }}</h5>
                <div class="skor">{{ $hasil->skor_tim_a }}</div>
            </div>
            <span class="text-secondary fw-bold">VS</span>
            <div>
                <h5 class="mb-0">{{ $hasil->timB->nama_tim }}</h5>
                <div class="skor">{{ $hasil->skor_tim_b }}</div>
            </div>
        </div>

        <p class="mt-4 mb-1">Pemenang: <strong style="color:#f2c14e;">{{ $hasil->pemenang() }}</strong></p>
        <p class="info mb-0">Tanggal: {{ \Carbon\Carbon::parse($hasil->jadwal->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</p>
        <p class="info">Tempat: {{ $hasil->jadwal->tempat }}</p>

        @if($hasil->catatan)
            <hr style="border-color:#34445c;">
            <p class="text-start mb-0"><strong>Catatan:</strong> {{ $hasil->catatan }}</p>
        @endif
    </div>
</div>
@endsection
