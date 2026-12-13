@extends('layouts.admin')
@section('title', 'Data Jadwal Pertandingan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0">Data Jadwal Pertandingan</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('jadwal.exportPdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">+ Tambah Jadwal</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white align-middle datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Event</th>
                <th>Gambar</th>
                <th>Nama Event</th>
                <th>Kategori Game</th>
                <th>Tanggal</th>
                <th>Tempat</th>
                <th>Penanggung Jawab</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $jadwal)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $jadwal->id_event }}</td>
                <td><img src="{{ asset('storage/' . $jadwal->gambar) }}" width="100" alt=""></td>
                <td>{{ $jadwal->nama_event }}</td>
                <td>{{ $jadwal->kategori_game }}</td>
                <td>{{ $jadwal->tanggal }}</td>
                <td>{{ $jadwal->tempat }}</td>
                <td>{{ $jadwal->penanggung_jawab }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('jadwal.show', $jadwal->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
