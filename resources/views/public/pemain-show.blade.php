@extends('layouts.public')
@section('title', $pemain->nickname . ' - UNPAM ESPORT')
@section('content')
<div class="container py-5" style="max-width: 800px;">
    <a href="{{ route('public.tim.show', $pemain->tim) }}" class="text-warning small">← Kembali ke tim {{ $pemain->tim->nama_tim }}</a>

    <div class="card-gelap mt-3 p-4">
        <span class="badge game-badge mb-3">{{ $pemain->posisi }}</span>
        <h2 class="fw-bold" style="color:#f2c14e;">{{ $pemain->nickname }}</h2>
        <p class="muted mb-4">{{ $pemain->nama_lengkap }}</p>

        <table class="table table-dark table-borderless mb-0">
            <tr><th style="width: 35%;">Tim</th><td><a href="{{ route('public.tim.show', $pemain->tim) }}" class="text-warning">{{ $pemain->tim->nama_tim }}</a></td></tr>
            <tr><th>Posisi</th><td>{{ $pemain->posisi }}</td></tr>
            <tr><th>Tanggal Lahir</th><td>{{ \Carbon\Carbon::parse($pemain->tanggal_lahir)->locale('id')->translatedFormat('d F Y') }}</td></tr>
            <tr><th>Usia</th><td>{{ $usia }} tahun</td></tr>
        </table>
    </div>
</div>
@endsection
