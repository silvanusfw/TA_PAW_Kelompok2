<div class="mb-3">
    <label for="nama" class="form-label">Nama Venue</label>
    <input type="text" name="nama" id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $venue->nama ?? '') }}">

    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kota" class="form-label">Kota</label>
    <input type="text" name="kota" id="kota"
           class="form-control @error('kota') is-invalid @enderror"
           value="{{ old('kota', $venue->kota ?? '') }}">

    @error('kota')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea name="alamat" id="alamat"
              class="form-control @error('alamat') is-invalid @enderror"
              rows="3">{{ old('alamat', $venue->alamat ?? '') }}</textarea>

    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
