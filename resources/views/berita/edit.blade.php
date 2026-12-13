@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h3 class="mb-4">Edit Berita</h3>
    @include('berita._form')
</div></div>
@endsection
