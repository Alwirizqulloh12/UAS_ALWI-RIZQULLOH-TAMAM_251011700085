@php $isEdit = isset($berita); @endphp
<form action="{{ $isEdit ? route('berita.update', $berita) : route('berita.store') }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul ?? '') }}">
        @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $berita->penulis ?? '') }}">
            @error('penulis') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal Terbit</label>
            <input type="date" name="tanggal_terbit" class="form-control" value="{{ old('tanggal_terbit', $berita->tanggal_terbit ?? '') }}">
            @error('tanggal_terbit') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Gambar (opsional)</label>
        @if($isEdit && $berita->gambar)
            <div class="mb-2"><img src="{{ asset('storage/' . $berita->gambar) }}" width="150" alt=""></div>
            <small class="text-muted d-block mb-1">Kosongkan jika tidak ingin mengganti gambar.</small>
        @endif
        <input type="file" name="gambar" class="form-control">
        @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Isi Berita</label>
        <textarea name="isi" rows="10" class="form-control">{{ old('isi', $berita->isi ?? '') }}</textarea>
        @error('isi') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('berita.index') }}" class="btn btn-secondary">Kembali</a>
</form>
