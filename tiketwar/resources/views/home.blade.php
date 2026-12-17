@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
    <section class="home-hero" style="background-image: url('{{ asset('images/background_hero_hd.jpg') }}');">
        <div class="home-hero-content">
            <h1 class="display-3 fw-bold">Selamat Datang di <span>TiketWar</span></h1>
            <p class="lead">Tempat war tiket konser paling gercep!</p>
            <a href="{{ route('konser.index') }}" class="btn btn-gold btn-lg">Lihat Daftar Konser</a>
        </div>
    </section>

    <section class="home-stats container py-5" aria-label="Statistik TiketWar">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card home-stat-card text-center h-100">
                    <div class="card-body">
                        <div class="display-6">{{ $jumlahKonser }}</div>
                        <div class="home-stat-label">Jumlah Konser</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card home-stat-card text-center h-100">
                    <div class="card-body">
                        <div class="display-6">{{ $jumlahPromotor }}</div>
                        <div class="home-stat-label">Jumlah Promotor</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card home-stat-card text-center h-100">
                    <div class="card-body">
                        <div class="display-6">{{ number_format($totalSisa, 0, ',', '.') }}</div>
                        <div class="home-stat-label">Total Sisa Tiket</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
