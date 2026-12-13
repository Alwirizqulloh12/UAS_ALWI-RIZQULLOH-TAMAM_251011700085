@extends('layouts.admin')
@section('title', 'Detail Jadwal')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4">Detail Jadwal Pertandingan</h3>

        <div class="row">
            <div class="col-md-4 mb-3">
                <img src="{{ asset('storage/' . $jadwalPertandingan->gambar) }}"
                    alt="{{ $jadwalPertandingan->nama_event }}" class="img-fluid rounded">
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th style="width: 40%">ID Event</th><td>{{ $jadwalPertandingan->id_event }}</td></tr>
                    <tr><th>Nama Event</th><td>{{ $jadwalPertandingan->nama_event }}</td></tr>
                    <tr><th>Kategori Game</th><td>{{ $jadwalPertandingan->kategori_game }}</td></tr>
                    <tr><th>Tanggal</th><td>{{ $jadwalPertandingan->tanggal }}</td></tr>
                    <tr><th>Tempat</th><td>{{ $jadwalPertandingan->tempat }}</td></tr>
                    <tr><th>Penanggung Jawab</th><td>{{ $jadwalPertandingan->penanggung_jawab }}</td></tr>
                    <tr><th>Dibuat</th><td>{{ $jadwalPertandingan->created_at->format('d-m-Y H:i') }}</td></tr>
                </table>

                <a href="{{ route('jadwal.edit', $jadwalPertandingan) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
