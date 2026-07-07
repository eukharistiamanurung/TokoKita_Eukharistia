@extends('layouts.app')

@section('title','Dashboard Anggota')

@section('content')

<div class="container">

    <h2>Dashboard Anggota</h2>

    <div class="alert alert-info">

        Selamat datang

        <strong>{{ Auth::user()->name }}</strong>

    </div>

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <h5>Total Buku</h5>

                    <h2>{{ $totalBuku }}</h2>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-4">

        <a href="{{ route('buku.index') }}" class="btn btn-success">

            Lihat Koleksi Buku

        </a>

    </div>

</div>

@endsection