@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">

    <h1 class="h3 mb-0">Daftar Produk Tersedia</h1>

    <div>

        @auth
            @if(Auth::user()->role == 'admin_produk')

                <a href="{{ route('produk.create') }}"
                   class="btn btn-primary">
                    Tambah Produk
                </a>

                <a href="{{ route('produk.pdf') }}"
                   class="btn btn-danger">
                    Export PDF
                </a>

            @endif
        @endauth

    </div>

</div>

<div class="row">

    @forelse($data_produk as $item)

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm h-100">

                {{-- Gambar Produk --}}
                @if($item->gambar)

                    <img src="{{ asset('storage/'.$item->gambar) }}"
                         class="card-img-top"
                         style="height:220px; object-fit:cover;"
                         alt="{{ $item->nama_produk }}">

                @else

                    <img src="https://via.placeholder.com/400x220?text=Produk"
                         class="card-img-top"
                         style="height:220px; object-fit:cover;"
                         alt="Tidak Ada Gambar">

                @endif

                <div class="card-body">

                    <h5 class="card-title">
                        {{ $item->nama_produk }}
                    </h5>

                    <h6 class="text-primary fw-bold">
                        Rp {{ number_format($item->harga,0,',','.') }}
                    </h6>

                    <p class="text-muted">
                        {{ Str::limit($item->deskripsi,60) }}
                    </p>

                    @if($item->stok > 0)

                        <span class="badge bg-success">
                            Stok : {{ $item->stok }}
                        </span>

                    @else

                        <span class="badge bg-danger">
                            Stok Habis
                        </span>

                    @endif

                </div>

                @auth
                    @if(Auth::user()->role == 'admin_produk')

                    <div class="card-footer bg-white">

                        <div class="d-flex">

                            <a href="{{ route('produk.edit',$item->id) }}"
                               class="btn btn-warning w-50 me-2">
                                Edit
                            </a>

                            <form action="{{ route('produk.destroy',$item->id) }}"
                                  method="POST"
                                  class="w-50"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger w-100">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                    @endif
                @endauth

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-info text-center">
                Belum ada data produk.
            </div>

        </div>

    @endforelse

</div>

@endsection