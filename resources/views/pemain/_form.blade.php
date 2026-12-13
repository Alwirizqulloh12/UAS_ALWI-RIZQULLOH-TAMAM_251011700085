@php $isEdit = isset($pemain); @endphp
<form action="{{ $isEdit ? route('pemain.update', $pemain) : route('pemain.store') }}" method="POST">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Tim</label>
        <select name="tim_id" class="form-select">
            <option value="">-- Pilih Tim --</option>
            @foreach($tims as $t)
                <option value="{{ $t->id }}" {{ old('tim_id', $pemain->tim_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->nama_tim }}</option>
            @endforeach
        </select>
        @error('tim_id') <small class="text-danger">{{ $message }}</small> @enderror
        @if($tims->isEmpty())
            <small class="text-muted">Belum ada tim. <a href="{{ route('tim.create') }}">Tambah tim dulu</a>.</small>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $pemain->nama_lengkap ?? '') }}">
        @error('nama_lengkap') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nickname</label>
        <input type="text" name="nickname" class="form-control" value="{{ old('nickname', $pemain->nickname ?? '') }}">
        @error('nickname') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Posisi</label>
        <input type="text" name="posisi" class="form-control" placeholder="Contoh: Jungler, Carry, Support" value="{{ old('posisi', $pemain->posisi ?? '') }}">
        @error('posisi') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pemain->tanggal_lahir ?? '') }}">
        @error('tanggal_lahir') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('pemain.index') }}" class="btn btn-secondary">Kembali</a>
</form>
