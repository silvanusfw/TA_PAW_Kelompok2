<div class="mb-3">
    <label for="nama" class="form-label">Nama Genre</label>
    <input type="text" name="nama" id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $genre->nama ?? '') }}">

    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
