@extends('layouts.public')
@section('title', $berita->judul . ' - UNPAM ESPORT')
@section('content')
<div class="container py-5" style="max-width: 800px;">
    <a href="{{ route('public.berita.index') }}" class="text-warning small">← Kembali ke daftar berita</a>

    <h2 class="mt-3 fw-bold">{{ $berita->judul }}</h2>
    <p class="info">{{ $berita->tanggal_terbit }} · Oleh {{ $berita->penulis }}</p>

    @if($berita->gambar)
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="img-fluid rounded my-4">
    @endif

    <div class="mt-4" style="line-height: 1.8; white-space: pre-line;">{{ $berita->isi }}</div>
</div>
@endsection
