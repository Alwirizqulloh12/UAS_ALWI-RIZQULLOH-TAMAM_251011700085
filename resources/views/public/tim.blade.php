@extends('layouts.public')
@section('title', 'Tim & Pemain - UNPAM ESPORT')
@section('content')
<div class="container py-5">
    <h3 class="section-title mb-4">Tim & Pemain</h3>

    <div class="row g-4">
        @forelse($tims as $tim)
            <div class="col-md-6 col-lg-4">
                <div class="card-gelap p-4 h-100">
                    <span class="badge game-badge mb-2">{{ $tim->kategori_game }}</span>
                    <h5>{{ $tim->nama_tim }}</h5>
                    <p class="info">Kota: {{ $tim->kota }}</p>
                    <p class="info">Manajer: {{ $tim->manajer }}</p>
                    <p class="info">Berdiri: {{ $tim->tahun_berdiri }}</p>

                    <hr style="border-color:#34445c;">
                    <p class="info mb-2"><strong class="text-white">Daftar Pemain</strong></p>
                    @forelse($tim->pemains as $p)
                        <p class="info mb-1">
                            <span class="text-white">{{ $p->nickname }}</span>
                            · {{ $p->nama_lengkap }} ({{ $p->posisi }})
                        </p>
                    @empty
                        <p class="info mb-0">Belum ada pemain.</p>
                    @endforelse
                    <a href="{{ route('public.tim.show', $tim) }}" class="btn btn-warning btn-sm mt-3">Lihat Detail</a>
                </div>
            </div>
        @empty
            <div class="col-12 text-center muted">Belum ada tim terdaftar.</div>
        @endforelse
    </div>
</div>
@endsection
