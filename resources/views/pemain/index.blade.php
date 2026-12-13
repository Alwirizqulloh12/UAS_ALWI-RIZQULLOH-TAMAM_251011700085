@extends('layouts.admin')
@section('title', 'Data Pemain')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Data Pemain</h2>
    <a href="{{ route('pemain.create') }}" class="btn btn-primary">+ Tambah Pemain</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white align-middle datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nickname</th>
                <th>Nama Lengkap</th>
                <th>Tim</th>
                <th>Posisi</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemains as $pemain)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pemain->nickname }}</td>
                <td>{{ $pemain->nama_lengkap }}</td>
                <td>{{ $pemain->tim->nama_tim }}</td>
                <td>{{ $pemain->posisi }}</td>
                <td>{{ $pemain->tanggal_lahir }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('pemain.edit', $pemain) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pemain.destroy', $pemain) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus pemain ini?')">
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
