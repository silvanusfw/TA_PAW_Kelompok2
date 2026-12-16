    <div class="mb-3">
        <label for="promotor_id" class="form-label">Promotor</label>
        <select name="promotor_id" id="promotor_id" class="form-select @error('promotor_id') is-invalid @enderror">
            <option value="">-- Pilih promotor --</option>
            @foreach ($daftarPromotor as $promotor)
                <option value="{{ $promotor->id }}"
                    @selected(old('promotor_id', $konser->promotor_id ?? '') == $promotor->id)>
                    {{ $promotor->nama }}
                </option>
            @endforeach
        </select>
        @error('promotor_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="venue_id" class="form-label">Venue</label>

        <select name="venue_id" id="venue_id"
            class="form-select @error('venue_id') is-invalid @enderror">

            <option value="">-- Pilih venue --</option>

            @foreach ($daftarVenue as $venue)
                <option value="{{ $venue->id }}"
                    @selected(old('venue_id', $konser->venue_id ?? '') == $venue->id)>
                    {{ $venue->nama }} - {{ $venue->kota }}
                </option>
            @endforeach
        </select>

        @error('venue_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="genre_id" class="form-label">Genre</label>

        <select name="genre_id" id="genre_id"
            class="form-select @error('genre_id') is-invalid @enderror">

            <option value="">-- Pilih genre --</option>

            @foreach ($daftarGenre as $genre)
                <option value="{{ $genre->id }}"
                    @selected(old('genre_id', $konser->genre_id ?? '') == $genre->id)>
                    {{ $genre->nama }}
                </option>
            @endforeach
        </select>

        @error('genre_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nama" class="form-label">Nama Konser</label>
        <input type="text" name="nama" id="nama" 
            class="form-control @error('nama') is-invalid @enderror" 
            value="{{ old('nama', $konser->nama ?? '') }}">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="kota" class="form-label">Kota</label>
        <input type="text" name="kota" id="kota"
            class="form-control @error('kota') is-invalid @enderror"
            value="{{ old('kota', $konser->kota ?? '') }}">
        @error('kota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" min="0" name="harga" id="harga"
            class="form-control @error('harga') is-invalid @enderror"
            value="{{ old('harga', $konser->harga ?? '') }}">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="sisa" class="form-label">Sisa Tiket</label>
        <input type="number" min="0" name="sisa" id="sisa"
            class="form-control @error('sisa') is-invalid @enderror"
            value="{{ old('sisa', $konser->sisa ?? '') }}">
        @error('sisa')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal"
            class="form-control @error('tanggal') is-invalid @enderror"
            value="{{ old('tanggal', $konser->tanggal ?? '') }}">
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>

        <textarea
            name="deskripsi"
            id="deskripsi"
            rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror"
        >{{ old('deskripsi', $konser->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
    <label for="poster" class="form-label">Poster Konser * (PNG, JPG, JPEG — Maks. 2MB)</label>
    <input type="file"
           name="poster"
           id="poster"
           class="form-control @error('poster') is-invalid @enderror"
           accept="image/jpeg,image/png,image/webp">

    @error('poster')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(isset($konser) && $konser->poster)
        <div class="mt-2">
            <small class="text-muted d-block">Poster saat ini:</small>
            <img src="{{ $konser->poster_url }}"
                 alt="Poster {{ $konser->nama }}"
                 class="img-thumbnail mt-1"
                 style="max-height: 160px; object-fit: cover;">
        </div>
    @endif
</div>

</div>