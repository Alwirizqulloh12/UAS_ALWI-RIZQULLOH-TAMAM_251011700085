@extends('layouts.admin')
@section('title', 'Tambah Pemain')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4">Tambah Pemain</h3>
        @include('pemain._form')
    </div>
</div>
@endsection
