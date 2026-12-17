@extends('layouts.main')

@section('title', 'Daftar Konser')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Daftar Konser</h1>
        <a href="{{ route('konser.create') }}" class="btn btn-success">Tambah Konser</a>
    </div>

    <form action="{{ route('konser.index') }}" method="GET"
        class="row g-2 align-items-end mb-3">

        <div class="col-md-3">
            <label for="search" class="form-label">Cari Konser</label>
            <input type="text" name="search" id="search"
                class="form-control"
                placeholder="Masukkan nama konser..."
                value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <label for="kota" class="form-label">Kota</label>
            <select name="kota" id="kota" class="form-select">
                <option value="">Semua kota</option>

                @foreach ($daftarKota as $kota)
                    <option value="{{ $kota }}"
                        @selected(request('kota') == $kota)>
                        {{ $kota }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label for="genre_id" class="form-label">Genre</label>
            <select name="genre_id" id="genre_id" class="form-select">
                <option value="">Semua genre</option>

                @foreach ($daftarGenre as $genre)
                    <option value="{{ $genre->id }}"
                        @selected(request('genre_id') == $genre->id)>
                        {{ $genre->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label for="venue_id" class="form-label">Venue</label>
            <select name="venue_id" id="venue_id" class="form-select">
                <option value="">Semua venue</option>

                @foreach ($daftarVenue as $venue)
                    <option value="{{ $venue->id }}"
                        @selected(request('venue_id') == $venue->id)>
                        {{ $venue->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('konser.index') }}"class="btn btn-outline-secondary">Reset</a>
        </div>

    </form>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Konser</th>
                <th>Promotor</th>
                <th>Kota</th>
                <th>Venue</th>
                <th>Genre</th>
                <th>Tanggal</th>
                <th>Harga</th>
                <th>Sisa</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarKonser as $konser)
                <tr>
                    <td>{{ $daftarKonser->firstItem() + $loop->index }}</td>

                    <td>
                        <img src="{{ $konser->poster_url }}"
                            alt="Poster {{ $konser->nama }}"
                            class="rounded"
                            style="width: 60px; height: 80px; object-fit: cover;">
                    </td>

                    <td class="{{ $konser->sisa == 0 ? 'sold-out' : '' }}">
                        {{ $konser->nama }}
                    </td>

                    <td>{{ $konser->promotor->nama }}</td>
                    <td>{{ $konser->kota }}</td>
                    <td>{{ $konser->venue->nama }}</td>
                    <td>{{ $konser->genre->nama }}</td>

                    <td>{{ date('d-m-Y', strtotime($konser->tanggal)) }}</td>

                    <td>
                        Rp{{ number_format($konser->harga, 0, ',', '.') }}
                    </td>

                    <td>{{ $konser->sisa }}</td>

                    <td>
                        @if ($konser->sisa > 10)
                            <span class="badge bg-success">Tersedia</span>
                        @elseif ($konser->sisa > 0)
                            <span class="badge bg-warning text-dark">
                                Hampir habis
                            </span>
                        @else
                            <span class="badge bg-danger">Sold Out</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-grid gap-2 konser-actions">
                            <a href="{{ route('konser.detail', ['id' => $konser->id]) }}"
                                class="btn btn-sm btn-primary btn-detail w-100">
                                Detail
                            </a>

                            @auth
                                <div class="konser-action-row">
                                    <a href="{{ route('konser.edit', ['id' => $konser->id]) }}"
                                        class="btn btn-sm btn-warning w-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('konser.destroy', ['id' => $konser->id]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus konser ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger w-100">Hapus</button>
                                    </form>
                                </div>
                            @endauth
                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="12" class="text-center">
                        @if (request()->hasAny(['search', 'kota', 'genre_id', 'venue_id']))
                            Tidak ditemukan konser yang sesuai dengan pencarian atau filter.
                        @else
                            Belum ada konser.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($daftarKonser->hasPages())
        <div class="d-flex flex-column align-items-center mt-4">
            <nav>
                <ul class="pagination mb-0">
                    @if ($daftarKonser->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&lsaquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $daftarKonser->previousPageUrl() }}">
                                &lsaquo;
                            </a>
                        </li>
                    @endif

                    @foreach ($daftarKonser->getUrlRange(1, $daftarKonser->lastPage()) as $page => $url)
                        <li class="page-item {{ $daftarKonser->currentPage() == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">
                                {{ $page }}
                            </a>
                        </li>
                    @endforeach

                    @if ($daftarKonser->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $daftarKonser->nextPageUrl() }}">
                                &rsaquo;
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">&rsaquo;</span>
                        </li>
                    @endif

                </ul>
            </nav>

            <small class="text-muted mt-2">
                Showing {{ $daftarKonser->firstItem() ?? 0 }}
                to {{ $daftarKonser->lastItem() ?? 0 }}
                of {{ $daftarKonser->total() }} results
            </small>

        </div>
    @endif

@endsection