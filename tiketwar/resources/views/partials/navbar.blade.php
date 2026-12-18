<nav class="navbar navbar-expand-xxl navbar-dark site-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Tiket<span>War</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav site-nav-links">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('konser.*')) active @endif" href="{{ route('konser.index') }}">Konser</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('promotor.*')) active @endif" href="{{ route('promotor.index') }}">Promotor</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('tentang')) active @endif" href="{{ route('tentang') }}">Tentang</a></li>

                @auth
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('genre.*')) active @endif" href="{{ route('genre.index') }}">Genre</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('venue.*')) active @endif" href="{{ route('venue.index') }}">Venue</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('pesanan.*')) active @endif" href="{{ route('pesanan.index') }}">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('laporan.*')) active @endif" href="{{ route('laporan.index') }}">Laporan</a></li>
                @endauth
            </ul>

            <ul class="navbar-nav ms-xxl-auto site-account-links">
                @auth
                    <li class="nav-item d-flex align-items-center me-2">
                        <span class="navbar-text">{{ auth()->user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('akun.password')) active @endif" href="{{ route('akun.password') }}">Ganti Kata Sandi</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-gold">Keluar</button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li class="nav-item"><a class="btn btn-sm btn-outline-gold" href="{{ route('login') }}">Login Admin</a></li>
                @endguest
            </ul>
        </div>
    </div>
</nav>