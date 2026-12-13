@extends('layouts.public')
@section('title', 'UNPAM ESPORT - Beranda')
@section('content')

<section class="hero">
    <div class="container">
        <p class="text-uppercase" style="letter-spacing:4px;color:#f2c14e;">Universitas Pamulang</p>
        <h1>UNPAM <span>ESPORT</span></h1>
        <p class="mt-3">Informasi jadwal, hasil pertandingan, berita, dan tim esports Universitas Pamulang.</p>
        <a href="{{ route('public.jadwal') }}" class="btn btn-warning mt-3">Lihat Jadwal</a>
    </div>
</section>

<div class="container py-5">

    <h3 class="section-title mb-4">Jadwal Mendatang</h3>
    <div class="row g-4 mb-5">
        @forelse($jadwalMendatang as $j)
            <div class="col-md-4">
                <div class="card-gelap">
                    <img src="{{ asset('storage/' . $j->gambar) }}" alt="{{ $j->nama_event }}">
                    <div class="card-body">
                        <span class="badge game-badge mb-2">{{ $j->kategori_game }}</span>
                        <h5>{{ $j->nama_event }}</h5>
                        <p class="info">Tanggal: {{ $j->tanggal }}</p>
                        <p class="info mb-0">Tempat: {{ $j->tempat }}</p>
                        <a href="{{ route('public.jadwal.show', $j) }}" class="small text-warning d-block mt-2">Lihat detail →</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 muted">Belum ada jadwal mendatang.</div>
        @endforelse
    </div>

    <h3 class="section-title mb-4">Hasil Terbaru</h3>
    <div class="row g-4 mb-5">
        @forelse($hasilTerbaru as $h)
            <div class="col-md-4">
                <div class="card-gelap p-4 text-center">
                    <p class="info mb-2">{{ $h->jadwal->nama_event }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>{{ $h->timA->nama_tim }}</span>
                        <span class="skor">{{ $h->skor_tim_a }} - {{ $h->skor_tim_b }}</span>
                        <span>{{ $h->timB->nama_tim }}</span>
                    </div>
                    <p class="info mt-3 mb-0">Pemenang: <strong class="text-white">{{ $h->pemenang() }}</strong></p>
                    <a href="{{ route('public.hasil.show', $h) }}" class="small text-warning d-block mt-2">Lihat detail →</a>
                </div>
            </div>
        @empty
            <div class="col-12 muted">Belum ada hasil pertandingan.</div>
        @endforelse
    </div>

    <h3 class="section-title mb-4">Berita Terbaru</h3>
    <div class="row g-4">
        @forelse($beritaTerbaru as $b)
            <div class="col-md-4">
                <div class="card-gelap">
                    @if($b->gambar)
                        <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}">
                    @endif
                    <div class="card-body">
                        <p class="info">{{ $b->tanggal_terbit }} · {{ $b->penulis }}</p>
                        <a href="{{ route('public.berita.show', $b) }}"><h5>{{ $b->judul }}</h5></a>
                        <a href="{{ route('public.berita.show', $b) }}" class="small text-warning">Baca selengkapnya →</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 muted">Belum ada berita.</div>
        @endforelse
    </div>

</div>
@endsection
