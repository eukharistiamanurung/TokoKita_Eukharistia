@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Riwayat Pesanan Saya</h2>

        <a href="{{ route('pesanan.create') }}"
           class="btn btn-primary">

            + Buat Pesanan

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @if($pesanans->count())

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>

                        <th>Produk</th>

                        <th>Jumlah</th>

                        <th>Total Harga</th>

                        <th>Status</th>

                        <th>Tanggal</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($pesanans as $pesanan)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            @if($pesanan->produk)

                                {{ $pesanan->produk->nama_produk }}

                            @else

                                Produk telah dihapus

                            @endif

                        </td>

                        <td>

                            {{ $pesanan->jumlah }}

                        </td>

                        <td>

                            Rp {{ number_format($pesanan->total_harga,0,',','.') }}

                        </td>

                        <td>

                            @if($pesanan->status == 'Menunggu Pembayaran')

                                <span class="badge bg-warning text-dark">

                                    {{ $pesanan->status }}

                                </span>

                            @elseif($pesanan->status == 'Diproses')

                                <span class="badge bg-info">

                                    {{ $pesanan->status }}

                                </span>

                            @elseif($pesanan->status == 'Dikirim')

                                <span class="badge bg-primary">

                                    {{ $pesanan->status }}

                                </span>

                            @else

                                <span class="badge bg-success">

                                    {{ $pesanan->status }}

                                </span>

                            @endif

                        </td>

                        <td>

                            {{ $pesanan->created_at->format('d-m-Y') }}

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

    @else

        <div class="alert alert-info text-center">

            Anda belum memiliki pesanan.

        </div>

    @endif

</div>

@endsection