@extends('layouts.admin')
@section('title', 'Edit Hasil')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4">Edit Hasil Pertandingan</h3>
        @include('hasil._form')
    </div>
</div>
@endsection
