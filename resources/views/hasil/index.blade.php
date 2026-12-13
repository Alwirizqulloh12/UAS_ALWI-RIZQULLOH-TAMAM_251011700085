@extends('layouts.admin')
@section('title', 'Hasil Pertandingan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Hasil Pertandingan</h2>
    <a href="{{ route('hasil.create') }}" class="btn btn-primary">+ Tambah Hasil</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white align-middle datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Event</th>
                <th>Tim A</th>
                <th>Skor</th>
                <th>Tim B</th>
                <th>Pemenang</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasils as $hasil)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $hasil->jadwal->nama_event }}</td>
                <td>{{ $hasil->timA->nama_tim }}</td>
                <td class="text-center fw-bold">{{ $hasil->skor_tim_a }} - {{ $hasil->skor_tim_b }}</td>
                <td>{{ $hasil->timB->nama_tim }}</td>
                <td><span class="badge bg-success">{{ $hasil->pemenang() }}</span></td>
                <td>{{ $hasil->catatan ?? '-' }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('hasil.edit', $hasil) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('hasil.destroy', $hasil) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus hasil pertandingan ini?')">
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
