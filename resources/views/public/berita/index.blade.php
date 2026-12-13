@extends('layouts.public')
@section('title', 'Berita - UNPAM ESPORT')
@section('content')
<div class="container py-5">
    <h3 class="section-title mb-4">Berita</h3>

    <div class="row g-4">
        @forelse($beritas as $b)
            <div class="col-md-6 col-lg-4">
                <div class="card-gelap">
                    @if($b->gambar)
                        <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}">
                    @endif
                    <div class="card-body">
                        <p class="info">{{ $b->tanggal_terbit }} · {{ $b->penulis }}</p>
                        <a href="{{ route('public.berita.show', $b) }}"><h5>{{ $b->judul }}</h5></a>
                        <p class="info">{{ \Illuminate\Support\Str::limit(strip_tags($b->isi), 120) }}</p>
                        <a href="{{ route('public.berita.show', $b) }}" class="small text-warning">Baca selengkapnya →</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center muted">Belum ada berita.</div>
        @endforelse
    </div>
</div>
@endsection
