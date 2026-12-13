@extends('layouts.admin')
@section('title', 'Tambah Hasil')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4">Tambah Hasil Pertandingan</h3>
        @include('hasil._form')
    </div>
</div>
@endsection
