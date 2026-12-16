@extends('layouts.main')

@section('title', 'Ubah Venue')

@section('content')
    <h1 class="mb-3">Ubah Venue</h1>

    <form action="{{ route('venue.update', ['id' => $venue->id]) }}"
        method="POST">

        @csrf
        @method('PUT')

        @include('partials.venue-fields')

        <button type="submit" class="btn btn-primary">
            Perbarui
        </button>

        <a href="{{ route('venue.index') }}" class="btn btn-outline-secondary">
            Batal
        </a>
    </form>
@endsection
