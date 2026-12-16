@extends('layouts.main')

@section('title', 'Daftar Venue')

@section('content')
    <h1 class="mb-3">Daftar Venue</h1>

    <a href="{{ route('venue.create') }}" class="btn btn-success mb-3">
        + Tambah Venue
    </a>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Venue</th>
                    <th>Kota</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($daftarVenue as $venue)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $venue->nama }}</td>
                        <td>{{ $venue->kota }}</td>
                        <td>{{ $venue->alamat ?? '-' }}</td>
                        <td>
                            <a href="{{ route('venue.edit', ['id' => $venue->id]) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('venue.destroy', ['id' => $venue->id]) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus venue ini?')">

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
                        <td colspan="5" class="text-center">
                            Belum ada venue.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
