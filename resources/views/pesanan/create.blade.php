@extends('layouts.app')

@section('title', 'Pesan Produk')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        Form Pemesanan Produk
                    </h4>

                </div>

                <div class="card-body">

                    @if(session('error'))

                        <div class="alert alert-danger">

                            {{ session('error') }}

                        </div>

                    @endif

                    @if($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('pesanan.store') }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Produk
                            </label>

                            <select
                                class="form-select"
                                name="produk_id"
                                id="produk"
                                required>

                                <option value="">
                                    -- Pilih Produk --
                                </option>

                                @foreach($produks as $produk)

                                    <option
                                        value="{{ $produk->id }}"
                                        data-harga="{{ $produk->harga }}">

                                        {{ $produk->nama_produk }}
                                        -
                                        Rp {{ number_format($produk->harga,0,',','.') }}
                                        -
                                        Stok {{ $produk->stok }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Jumlah
                            </label>

                            <input
                                type="number"
                                name="jumlah"
                                id="jumlah"
                                class="form-control"
                                min="1"
                                value="1"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Total Harga
                            </label>

                            <input
                                type="text"
                                id="total"
                                class="form-control"
                                readonly>

                        </div>

                        <div class="text-end">

                            <a href="{{ route('produk.index') }}"
                               class="btn btn-secondary">

                                Kembali

                            </a>

                            <button
                                class="btn btn-success">

                                Pesan Sekarang

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const produk = document.getElementById('produk');

const jumlah = document.getElementById('jumlah');

const total = document.getElementById('total');

function hitungTotal(){

    let harga = produk.options[produk.selectedIndex]?.dataset.harga ?? 0;

    let qty = jumlah.value;

    total.value = "Rp " +

    (harga*qty).toLocaleString('id-ID');

}

produk.addEventListener('change', hitungTotal);

jumlah.addEventListener('keyup', hitungTotal);

jumlah.addEventListener('change', hitungTotal);

</script>

@endsection