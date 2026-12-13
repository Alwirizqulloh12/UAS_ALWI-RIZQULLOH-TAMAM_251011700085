@extends('layouts.admin')
@section('title', 'Data Berita')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Data Berita</h2>
    <a href="{{ route('berita.create') }}" class="btn btn-primary">+ Tambah Berita</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white align-middle datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tanggal Terbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($beritas as $berita)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" width="100" alt="">
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $berita->judul }}</td>
                <td>{{ $berita->penulis }}</td>
                <td>{{ $berita->tanggal_terbit }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('berita.edit', $berita) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('berita.destroy', $berita) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus berita ini?')">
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
