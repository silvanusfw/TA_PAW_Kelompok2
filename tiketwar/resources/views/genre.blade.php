@extends('layouts.main')

@section('title', 'Daftar Genre')

@section('content')
<h1 class="mb-3">Daftar Genre</h1>

<a href="{{ route('genre.create') }}" class="btn btn-success mb-3">
    + Tambah Genre
</a>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Genre</th>
                <th>Jumlah Konser</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarGenre as $genre)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $genre->nama }}</td>
                    <td>{{ $genre->konsers_count }}</td>
                    <td>
                        <a href="{{ route('genre.edit', ['id' => $genre->id]) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('genre.destroy', ['id' => $genre->id]) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Hapus genre ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada genre.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
