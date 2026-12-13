@extends('layouts.admin')
@section('title', 'Edit Pemain')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4">Edit Pemain</h3>
        @include('pemain._form')
    </div>
</div>
@endsection
