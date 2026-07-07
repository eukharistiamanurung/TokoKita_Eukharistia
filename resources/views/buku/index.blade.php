@extends('layouts.app')

@section('title','Data Buku')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>📚 Data Buku</h2>

    <div>

        @guest
            <a href="{{ route('login') }}" class="btn btn-primary">
                Login
            </a>
        @endguest

        @auth

            @if(Auth::user()->role=='pustakawan')

                <a href="{{ route('buku.create') }}"
                   class="btn btn-success">
                    + Tambah Buku
                </a>

                <a href="{{ route('buku.pdf') }}"
                   class="btn btn-danger">
                    Export PDF
                </a>

            @endif

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="d-inline">
                @csrf
                <button class="btn btn-secondary">
                    Logout
                </button>
            </form>

        @endauth

    </div>

</div>


@auth

    @if(Auth::user()->role=='pustakawan')

        <div class="alert alert-success">
            Selamat Datang,
            <strong>{{ Auth::user()->name }}</strong>
            (Pustakawan)
        </div>

    @elseif(Auth::user()->role=='anggota')

        <div class="alert alert-info">
            Selamat Datang,
            <strong>{{ Auth::user()->name }}</strong>
            (Anggota)
        </div>

    @endif

@endauth


<div class="card shadow">

    <div class="card-body">

        @if($bukus->count())

        <table class="table table-bordered table-hover align-middle text-center">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Tahun</th>
                    <th>Sinopsis</th>

                    @if(Auth::check() && Auth::user()->role=='pustakawan')
                    <th width="170">Aksi</th>
                    @endif

                </tr>

            </thead>

            <tbody>

            @foreach($bukus as $buku)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td width="120">

                        @if($buku->cover)

                            <img src="{{ asset('storage/'.$buku->cover) }}"
                                 width="90"
                                 class="img-thumbnail">

                        @else

                            <img src="https://via.placeholder.com/90x120?text=No+Cover"
                                 class="img-thumbnail">

                        @endif

                    </td>

                    <td>{{ $buku->judul }}</td>

                    <td>{{ $buku->pengarang }}</td>

                    <td>{{ $buku->tahun_terbit }}</td>

                    <td>{{ $buku->sinopsis }}</td>

                    @if(Auth::check() && Auth::user()->role=='pustakawan')

                    <td>

                        <a href="{{ route('buku.edit',$buku->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('buku.destroy',$buku->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus buku?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </form>

                    </td>

                    @endif

                </tr>

            @endforeach

            </tbody>

        </table>

        @else

        <div class="alert alert-warning text-center">
            Belum ada data buku.
        </div>

        @endif

    </div>

</div>

@endsection