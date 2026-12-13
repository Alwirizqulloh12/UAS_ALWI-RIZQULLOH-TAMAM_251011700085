@extends('layouts.admin')
@section('title', 'Data Tim')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Data Tim</h2>
    <a href="{{ route('tim.create') }}" class="btn btn-primary">+ Tambah Tim</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white align-middle datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Tim</th>
                <th>Kategori Game</th>
                <th>Kota</th>
                <th>Manajer</th>
                <th>Tahun Berdiri</th>
                <th>Jumlah Pemain</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tims as $tim)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $tim->nama_tim }}</td>
                <td>{{ $tim->kategori_game }}</td>
                <td>{{ $tim->kota }}</td>
                <td>{{ $tim->manajer }}</td>
                <td>{{ $tim->tahun_berdiri }}</td>
                <td>{{ $tim->pemains_count }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('tim.edit', $tim) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('tim.destroy', $tim) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus tim ini?')">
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
