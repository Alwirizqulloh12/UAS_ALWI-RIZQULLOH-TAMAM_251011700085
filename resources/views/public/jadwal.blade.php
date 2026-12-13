@extends('layouts.public')
@section('title', 'Jadwal Pertandingan - UNPAM ESPORT')
@section('content')
<div class="container py-5">
    <h3 class="section-title mb-4">Jadwal Pertandingan</h3>

    <div class="row mb-4 g-2">
        <div class="col-md-8">
            <input type="text" id="searchEvent" class="form-control search-box" placeholder="Cari nama event, game, lokasi...">
        </div>
        <div class="col-md-4">
            <select id="filterGame" class="form-select search-box">
                <option value="">Semua Game</option>
                <option value="Mobile Legends">Mobile Legends</option>
                <option value="PUBG Mobile">PUBG Mobile</option>
                <option value="Free Fire">Free Fire</option>
            </select>
        </div>
    </div>

    <div class="row g-4" id="eventList">
        @forelse($jadwals as $jadwal)
            <div class="col-md-6 col-lg-4 event-item">
                <div class="card-gelap">
                    <img src="{{ asset('storage/' . $jadwal->gambar) }}" alt="{{ $jadwal->nama_event }}">
                    <div class="card-body">
                        <span class="badge game-badge mb-3">{{ $jadwal->kategori_game }}</span>
                        <h5>{{ $jadwal->nama_event }}</h5>
                        <p class="info">ID Event: {{ $jadwal->id_event }}</p>
                        <p class="info">Tanggal: {{ $jadwal->tanggal }}</p>
                        <p class="info">Tempat: {{ $jadwal->tempat }}</p>
                        <p class="info mb-0">Penanggung Jawab: {{ $jadwal->penanggung_jawab }}</p>
                        <a href="{{ route('public.jadwal.show', $jadwal) }}" class="btn btn-warning btn-sm mt-3">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center muted">Belum ada jadwal pertandingan.</div>
        @endforelse
    </div>

    <p id="noResult" class="text-center muted mt-4" style="display:none;">Event tidak ditemukan.</p>
</div>

@push('scripts')
<script>
    const search = document.getElementById('searchEvent');
    const filter = document.getElementById('filterGame');
    const cards = document.querySelectorAll('.event-item');
    const noResult = document.getElementById('noResult');

    function filterEvents() {
        const keyword = search.value.toLowerCase();
        const category = filter.value.toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const content = card.textContent.toLowerCase();
            const cocok = content.includes(keyword) && (!category || content.includes(category));
            card.style.display = cocok ? '' : 'none';
            if (cocok) visible++;
        });
        noResult.style.display = visible === 0 ? 'block' : 'none';
    }

    search.addEventListener('input', filterEvents);
    filter.addEventListener('change', filterEvents);
</script>
@endpush
@endsection
