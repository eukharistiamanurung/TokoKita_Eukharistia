@extends('layouts.app')

@section('title','Dashboard Admin Produk')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Dashboard Admin Produk
    </h2>

    <div class="alert alert-success">
        Selamat Datang,
        <strong>{{ Auth::user()->name }}</strong>
        sebagai <b>Admin Produk</b>.
    </div>

    <div class="row">

        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5>Total Produk</h5>
                    <h2>{{ $totalProduk }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5>Total Pesanan</h5>
                    <h2>{{ $totalPesanan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5>Total Customer</h5>
                    <h2>{{ $totalCustomer }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5>Pendapatan</h5>
                    <h5>Rp {{ number_format($totalPendapatan,0,',','.') }}</h5>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow mt-4">

        <div class="card-header bg-dark text-white">
            Pesanan Terbaru
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                <tr>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>Status</th>
                </tr>

                </thead>

                <tbody>

                @foreach($pesananTerbaru as $pesanan)

                <tr>

                    <td>{{ $pesanan->user->name }}</td>

                    <td>{{ $pesanan->produk->nama_produk }}</td>

                    <td>{{ $pesanan->status }}</td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection