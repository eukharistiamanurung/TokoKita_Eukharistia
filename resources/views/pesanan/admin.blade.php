@extends('layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">Manajemen Pesanan</h2>

        <a href="{{ route('pesanan.pdf') }}" class="btn btn-danger">
            Export PDF
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    @if($pesanans->count())

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($pesanans as $pesanan)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $pesanan->user->name }}</td>

                        <td>{{ $pesanan->produk->nama_produk }}</td>

                        <td>{{ $pesanan->jumlah }}</td>

                        <td>

                            Rp {{ number_format($pesanan->total_harga,0,',','.') }}

                        </td>

                        <td>

                            @if($pesanan->status=='Menunggu Pembayaran')

                                <span class="badge bg-warning text-dark">

                                    {{ $pesanan->status }}

                                </span>

                            @elseif($pesanan->status=='Diproses')

                                <span class="badge bg-info">

                                    {{ $pesanan->status }}

                                </span>

                            @elseif($pesanan->status=='Dikirim')

                                <span class="badge bg-primary">

                                    {{ $pesanan->status }}

                                </span>

                            @elseif($pesanan->status=='Selesai')

                                <span class="badge bg-success">

                                    {{ $pesanan->status }}

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    {{ $pesanan->status }}

                                </span>

                            @endif

                        </td>

                        <td>

                            <form action="{{ route('admin.updateStatus',$pesanan->id) }}"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <select
                                    name="status"
                                    class="form-select mb-2">

                                    <option value="Menunggu Pembayaran"
                                        {{ $pesanan->status=='Menunggu Pembayaran' ? 'selected' : '' }}>
                                        Menunggu Pembayaran
                                    </option>

                                    <option value="Diproses"
                                        {{ $pesanan->status=='Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Dikirim"
                                        {{ $pesanan->status=='Dikirim' ? 'selected' : '' }}>
                                        Dikirim
                                    </option>

                                    <option value="Selesai"
                                        {{ $pesanan->status=='Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>

                                </select>

                                <button
                                    type="submit"
                                    class="btn btn-success btn-sm w-100">

                                    Simpan Perubahan

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

    @else

        <div class="alert alert-info text-center">

            Belum ada data pesanan.

        </div>

    @endif

</div>

@endsection