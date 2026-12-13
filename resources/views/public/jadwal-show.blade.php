@extends('layouts.public')
@section('title', $jadwalPertandingan->nama_event . ' - UNPAM ESPORT')
@section('content')
<div class="container py-5" style="max-width: 900px;">
    <a href="{{ route('public.jadwal') }}" class="text-warning small">← Kembali ke jadwal pertandingan</a>

    <div class="card-gelap mt-3">
        <img src="{{ asset('storage/' . $jadwalPertandingan->gambar) }}"
            alt="{{ $jadwalPertandingan->nama_event }}" style="max-height: 420px; object-fit: cover;">
        <div class="card-body p-4">
            <span class="badge game-badge mb-3">{{ $jadwalPertandingan->kategori_game }}</span>
            <h2 class="fw-bold" style="color:#f2c14e;">{{ $jadwalPertandingan->nama_event }}</h2>

            <table class="table table-dark table-borderless mt-4 mb-0">
                <tr><th style="width: 35%;">ID Event</th><td>{{ $jadwalPertandingan->id_event }}</td></tr>
                <tr><th>Kategori Game</th><td>{{ $jadwalPertandingan->kategori_game }}</td></tr>
                <tr><th>Tanggal</th><td>{{ \Carbon\Carbon::parse($jadwalPertandingan->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</td></tr>
                <tr><th>Tempat</th><td>{{ $jadwalPertandingan->tempat }}</td></tr>
                <tr><th>Penanggung Jawab</th><td>{{ $jadwalPertandingan->penanggung_jawab }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
