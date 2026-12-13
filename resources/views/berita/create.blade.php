@extends('layouts.admin')
@section('title', 'Tambah Berita')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h3 class="mb-4">Tambah Berita</h3>
    @include('berita._form')
</div></div>
@endsection
