@php $isEdit = isset($hasil); @endphp
<form action="{{ $isEdit ? route('hasil.update', $hasil) : route('hasil.store') }}" method="POST">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Pertandingan (dari Jadwal)</label>
        <select name="jadwal_pertandingan_id" class="form-select">
            <option value="">-- Pilih Jadwal --</option>
            @foreach($jadwals as $j)
                <option value="{{ $j->id }}" {{ old('jadwal_pertandingan_id', $hasil->jadwal_pertandingan_id ?? '') == $j->id ? 'selected' : '' }}>
                    {{ $j->nama_event }} ({{ $j->tanggal }})
                </option>
            @endforeach
        </select>
        @error('jadwal_pertandingan_id') <small class="text-danger">{{ $message }}</small> @enderror
        @if($jadwals->isEmpty())
            <small class="text-muted">Belum ada jadwal. <a href="{{ route('jadwal.create') }}">Tambah jadwal dulu</a>.</small>
        @endif
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tim A</label>
            <select name="tim_a_id" class="form-select">
                <option value="">-- Pilih Tim --</option>
                @foreach($tims as $t)
                    <option value="{{ $t->id }}" {{ old('tim_a_id', $hasil->tim_a_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->nama_tim }}</option>
                @endforeach
            </select>
            @error('tim_a_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Tim B</label>
            <select name="tim_b_id" class="form-select">
                <option value="">-- Pilih Tim --</option>
                @foreach($tims as $t)
                    <option value="{{ $t->id }}" {{ old('tim_b_id', $hasil->tim_b_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->nama_tim }}</option>
                @endforeach
            </select>
            @error('tim_b_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Skor Tim A</label>
            <input type="number" name="skor_tim_a" min="0" class="form-control" value="{{ old('skor_tim_a', $hasil->skor_tim_a ?? 0) }}">
            @error('skor_tim_a') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Skor Tim B</label>
            <input type="number" name="skor_tim_b" min="0" class="form-control" value="{{ old('skor_tim_b', $hasil->skor_tim_b ?? 0) }}">
            @error('skor_tim_b') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Catatan (opsional)</label>
        <textarea name="catatan" rows="3" class="form-control">{{ old('catatan', $hasil->catatan ?? '') }}</textarea>
        @error('catatan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('hasil.index') }}" class="btn btn-secondary">Kembali</a>
</form>
