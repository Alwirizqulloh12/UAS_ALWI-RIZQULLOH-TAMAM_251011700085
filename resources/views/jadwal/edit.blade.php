<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">Edit Jadwal Pertandingan</h3>

                <form action="{{ route('jadwal.update', $jadwalPertandingan->id) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">ID Event</label>
                        <input type="text" name="id_event" class="form-control"
                            value="{{ old('id_event', $jadwalPertandingan->id_event) }}">
                        @error('id_event') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini</label><br>
                        <img src="{{ asset('storage/' . $jadwalPertandingan->gambar) }}"
                            width="120" class="mb-2" alt="Gambar event">
                        <input type="file" name="gambar" class="form-control">
                        @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Event</label>
                        <input type="text" name="nama_event" class="form-control"
                            value="{{ old('nama_event', $jadwalPertandingan->nama_event) }}">
                        @error('nama_event') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori Game</label>
                        <select name="kategori_game" class="form-control" required>
                            <option value="">-- Pilih Game --</option>
                            <option value="Mobile Legends" {{ $jadwalPertandingan->kategori_game == 'Mobile Legends' ? 'selected' : '' }}>Mobile Legends</option>
                            <option value="PUBG Mobile" {{ $jadwalPertandingan->kategori_game == 'PUBG Mobile' ? 'selected' : '' }}>PUBG Mobile</option>
                            <option value="Free Fire" {{ $jadwalPertandingan->kategori_game == 'Free Fire' ? 'selected' : '' }}>Free Fire</option>
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $jadwalPertandingan->tanggal) }}">
                        @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tempat</label>
                        <input type="text" name="tempat" class="form-control"
                            value="{{ old('tempat', $jadwalPertandingan->tempat) }}">
                        @error('tempat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control"
                            value="{{ old('penanggung_jawab', $jadwalPertandingan->penanggung_jawab) }}">
                        @error('penanggung_jawab') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

</body>

</html>