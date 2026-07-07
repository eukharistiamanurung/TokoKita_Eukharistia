@extends('layouts.app')

@section('title','Dashboard Pustakawan')

@section('content')

<div class="container">

    <h2>Dashboard Pustakawan</h2>

    <div class="alert alert-success">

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

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <h5>Total Anggota</h5>

                    <h2>{{ $totalAnggota }}</h2>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-4">

        <a href="{{ route('buku.index') }}" class="btn btn-primary">

            Kelola Buku

        </a>

    </div>

</div>

@endsection