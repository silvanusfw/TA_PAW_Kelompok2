@extends('layouts.main')

@section('title', 'Ubah Genre')

@section('content')
    <h1 class="mb-3">Ubah Genre</h1>

    <form action="{{ route('genre.update', ['id' => $genre->id]) }}"
        method="POST">

        @csrf
        @method('PUT')

        @include('partials.genre-fields')

        <button type="submit" class="btn btn-primary">
            Perbarui
        </button>

        <a href="{{ route('genre.index') }}" class="btn btn-outline-secondary">
            Batal
        </a>
    </form>
@endsection
