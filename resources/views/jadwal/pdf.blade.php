<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jadwal Pertandingan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            vertical-align: middle;
        }
        th {
            background-color: #ddd;
        }
        img {
            width: 75px;
            height: 55px;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('images/logo-unpam.png');
        $logo = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;
    @endphp
    <table style="border: none; margin-bottom: 12px;">
        <tr>
            @if($logo)
            <td style="border: none; width: 70px; text-align: left;">
                <img src="{{ $logo }}" style="width: 55px; height: auto;">
            </td>
            @endif
            <td style="border: none; text-align: center;">
                <div style="font-size: 14px; font-weight: bold;">UNIVERSITAS PAMULANG</div>
                <div style="font-size: 11px;">UNPAM ESPORT</div>
                <h2 style="margin: 6px 0 0 0;">Data Jadwal Pertandingan</h2>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>ID Event</th>
                <th>Gambar</th>
                <th>Nama Event</th>
                <th>Kategori Game</th>
                <th>Tanggal</th>
                <th>Tempat</th>
                <th>Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $jadwal)
                <tr>
                    <td>{{ $jadwal->id_event }}</td>
                    <td>
                        <img src="{{ public_path('storage/' . $jadwal->gambar) }}">
                    </td>
                    <td>{{ $jadwal->nama_event }}</td>
                    <td>{{ $jadwal->kategori_game }}</td>
                    <td>{{ $jadwal->tanggal }}</td>
                    <td>{{ $jadwal->tempat }}</td>
                    <td>{{ $jadwal->penanggung_jawab }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data jadwal pertandingan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
