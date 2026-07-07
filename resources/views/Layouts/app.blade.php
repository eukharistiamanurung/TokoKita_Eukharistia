<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','TokoKita')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            TokoKita
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                @auth

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    {{-- ADMIN PRODUK --}}
                    @if(Auth::user()->role=='admin_produk')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('produk.index') }}">
                                Produk
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.pesanan') }}">
                                Kelola Pesanan
                            </a>
                        </li>

                    @endif

                    {{-- CUSTOMER --}}
                    @if(Auth::user()->role=='customer_produk')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('produk.index') }}">
                                Produk
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pesanan.index') }}">
                                Pesanan Saya
                            </a>
                        </li>

                    @endif

                    {{-- PUSTAKAWAN --}}
                    @if(Auth::user()->role=='pustakawan')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('buku.index') }}">
                                Perpustakaan
                            </a>
                        </li>

                    @endif

                    {{-- ANGGOTA --}}
                    @if(Auth::user()->role=='anggota')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('buku.index') }}">
                                Perpustakaan
                            </a>
                        </li>

                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tentang') }}">
                            Tentang
                        </a>
                    </li>

                @endauth

            </ul>

            <ul class="navbar-nav">

                @auth

                    <li class="nav-item">

                        <span class="navbar-text text-white me-3">

                            Halo,

                            <strong>{{ Auth::user()->name }}</strong>

                            @if(Auth::user()->role=='admin_produk')
                                (Admin Produk)
                            @elseif(Auth::user()->role=='customer_produk')
                                (Customer)
                            @elseif(Auth::user()->role=='pustakawan')
                                (Pustakawan)
                            @elseif(Auth::user()->role=='anggota')
                                (Anggota)
                            @endif

                        </span>

                    </li>

                    <li class="nav-item">

                        <form action="{{ route('logout') }}" method="POST">

                            @csrf

                            <button class="btn btn-danger btn-sm">

                                Logout

                            </button>

                        </form>

                    </li>

                @else

                    <li class="nav-item">

                        <a href="{{ route('login') }}" class="btn btn-light btn-sm">

                            Login

                        </a>

                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>

<div class="container py-4">

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    @yield('content')

</div>

<footer class="bg-white border-top text-center py-3 mt-5">

    <small>

        © {{ date('Y') }} TokoKita | Sistem Manajemen Produk, Buku & Pesanan

    </small>

</footer>

</body>
</html>