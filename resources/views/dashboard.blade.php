@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<h2 class="mb-4">

Dashboard

</h2>

<div class="row">

<div class="col-md-3">

<div class="card bg-primary text-white shadow">

<div class="card-body">

<h5>Total Produk</h5>

<h2>{{ $totalProduk }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-success text-white shadow">

<div class="card-body">

<h5>Total Buku</h5>

<h2>{{ $totalBuku }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-warning text-dark shadow">

<div class="card-body">

<h5>Total Pesanan</h5>

<h2>{{ $totalPesanan }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-danger text-white shadow">

<div class="card-body">

<h5>Total User</h5>

<h2>{{ $totalUser }}</h2>

</div>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-6">

<div class="card shadow">

<div class="card-body">

<h5>Total Pendapatan</h5>

<h2>

Rp {{ number_format($totalPendapatan,0,',','.') }}

</h2>

</div>

</div>

</div>

</div>

<div class="card mt-5 shadow">

<div class="card-header bg-dark text-white">

Pesanan Terbaru

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Customer</th>

<th>Produk</th>

<th>Total</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($pesananTerbaru as $pesanan)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $pesanan->user->name }}</td>

<td>{{ $pesanan->produk->nama_produk }}</td>

<td>

Rp {{ number_format($pesanan->total_harga,0,',','.') }}

</td>

<td>

{{ $pesanan->status }}

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection