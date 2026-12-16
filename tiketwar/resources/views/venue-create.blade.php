@extends('layouts.main')

@section('title', 'Tambah Venue')

@section('content')
    <h1 class="mb-3">Tambah Venue</h1>

    <form action="{{ route('venue.store') }}" method="POST">
        @csrf

        @include('partials.venue-fields')

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('venue.index') }}" class="btn btn-outline-secondary">
            Batal
        </a>
    </form>
@endsection
