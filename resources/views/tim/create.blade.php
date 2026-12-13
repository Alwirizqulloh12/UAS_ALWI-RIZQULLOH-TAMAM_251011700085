@extends('layouts.admin')
@section('title', 'Tambah Tim')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4">Tambah Tim</h3>
        @include('tim._form')
    </div>
</div>
@endsection
