@extends('layouts.main')

@section('title', $konser['nama'])

@section('content')
    <a href="{{ route('konser.index') }}" class="btn btn-outline-secondary mb-3">&larr; Kembali ke daftar</a>
    <div class="card">
        <div class="card-body">
            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <img src="{{ $konser->poster_url }}"
                         alt="Poster {{ $konser['nama'] }}"
                         class="img-fluid rounded w-100"
                         style="max-height: 420px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <h1 class="card-title h3">{{ $konser['nama'] }}</h1>
                    <p class="mb-1"> Genre: {{ $konser->genre->nama }}</p>
                    <p class="mb-1"> Venue: {{ $konser->venue->nama }}</p>
                    <p class="text-muted mb-1">Kota: {{ $konser['kota'] }}</p>
                    <p class="mb-1">Harga: Rp{{ number_format($konser['harga'], 0, ',', '.') }}</p>
                    <p>Sisa tiket: {{ $konser['sisa'] }}</p>
                    
                    @if ($konser->deskripsi)
                        <div class="mt-3">
                            <h5>Deskripsi</h5>
                            <p>{{ $konser->deskripsi }}</p>
                        </div>
                    @endif

                    @if ($konser->sisa > 0)
                        <a href="{{ route('pesanan.create', $konser) }}"> <button class="btn btn-primary">War Tiket Sekarang</button> </a>
                    @else
                        <button class="btn btn-secondary" disabled>Sold Out</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection