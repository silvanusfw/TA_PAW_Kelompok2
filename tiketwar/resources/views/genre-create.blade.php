@extends('layouts.main')

@section('title', 'Tambah Genre')

@section('content')
    <h1 class="mb-3">Tambah Genre</h1>

    <form action="{{ route('genre.store') }}" method="POST">
        @csrf

        @include('partials.genre-fields')

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('genre.index') }}" class="btn btn-outline-secondary">
            Batal
        </a>
    </form>
@endsection
