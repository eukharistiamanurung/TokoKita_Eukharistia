@extends('layouts.app')

@section('title','Dashboard Customer')

@section('content')

<div class="container">

    <h2>Dashboard Customer</h2>

    <div class="alert alert-primary">

        Selamat datang

        <strong>{{ Auth::user()->name }}</strong>

    </div>

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <h5>Total Pesanan Saya</h5>

                    <h2>{{ $pesananSaya }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <h5>Total Produk</h5>

                    <h2>{{ $totalProduk }}</h2>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-4">

        <a href="{{ route('produk.index') }}" class="btn btn-primary">

            Belanja Produk

        </a>

        <a href="{{ route('pesanan.index') }}" class="btn btn-success">

            Lihat Pesanan

        </a>

    </div>

</div>

@endsection