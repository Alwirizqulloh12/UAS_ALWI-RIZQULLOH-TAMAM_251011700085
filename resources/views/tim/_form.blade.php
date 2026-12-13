@php $isEdit = isset($tim); @endphp
<form action="{{ $isEdit ? route('tim.update', $tim) : route('tim.store') }}" method="POST">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Nama Tim</label>
        <input type="text" name="nama_tim" class="form-control" value="{{ old('nama_tim', $tim->nama_tim ?? '') }}">
        @error('nama_tim') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori Game</label>
        <select name="kategori_game" class="form-select">
            <option value="">-- Pilih Game --</option>
            @foreach(['Mobile Legends', 'PUBG Mobile', 'Free Fire'] as $game)
                <option value="{{ $game }}" {{ old('kategori_game', $tim->kategori_game ?? '') == $game ? 'selected' : '' }}>{{ $game }}</option>
            @endforeach
        </select>
        @error('kategori_game') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kota</label>
        <input type="text" name="kota" class="form-control" value="{{ old('kota', $tim->kota ?? '') }}">
        @error('kota') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Manajer</label>
        <input type="text" name="manajer" class="form-control" value="{{ old('manajer', $tim->manajer ?? '') }}">
        @error('manajer') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun Berdiri</label>
        <input type="number" name="tahun_berdiri" class="form-control" value="{{ old('tahun_berdiri', $tim->tahun_berdiri ?? '') }}">
        @error('tahun_berdiri') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('tim.index') }}" class="btn btn-secondary">Kembali</a>
</form>
