<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - UNPAM ESPORT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('jadwal.index') }}">
            @if(file_exists(public_path('images/logo-unpam.png')))
                <img src="{{ asset('images/logo-unpam.png') }}" alt="Logo UNPAM" height="36">
            @endif
            Admin UNPAM ESPORT
        </a>
        <div class="navbar-nav flex-row flex-wrap gap-2">
            <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active fw-bold' : '' }}" href="{{ route('jadwal.index') }}">Jadwal</a>
            <a class="nav-link {{ request()->routeIs('tim.*') ? 'active fw-bold' : '' }}" href="{{ route('tim.index') }}">Tim</a>
            <a class="nav-link {{ request()->routeIs('pemain.*') ? 'active fw-bold' : '' }}" href="{{ route('pemain.index') }}">Pemain</a>
            <a class="nav-link {{ request()->routeIs('hasil.*') ? 'active fw-bold' : '' }}" href="{{ route('hasil.index') }}">Hasil</a>
            <a class="nav-link {{ request()->routeIs('berita.*') ? 'active fw-bold' : '' }}" href="{{ route('berita.index') }}">Berita</a>
        </div>
        <div class="ms-auto d-flex gap-2 mt-2 mt-lg-0">
            <a href="{{ route('public.beranda') }}" class="btn btn-outline-light btn-sm">Beranda</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    // Teks Bahasa Indonesia untuk DataTables
    const DT_BAHASA = {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Menampilkan 0 data',
        infoFiltered: '(disaring dari _MAX_ data)',
        zeroRecords: 'Data yang dicari tidak ditemukan.',
        emptyTable: 'Belum ada data.',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
    };

    // Semua tabel dengan class "datatable" otomatis memakai DataTables
    $(function () {
        $('.datatable').DataTable({
            language: DT_BAHASA,
            order: [],
            pageLength: 10
        });
    });
</script>
@stack('scripts')
</body>
</html>
