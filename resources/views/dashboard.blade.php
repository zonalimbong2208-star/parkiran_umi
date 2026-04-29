@extends('layouts.app')

@section('content')

<h3 class="mb-4">Dashboard Parkiran Universitas Methodist Indonesia</h3>

<!-- Tombol Navigasi -->
<div class="mb-4">
    <a href="/kendaraan" class="btn btn-primary">Data Kendaraan</a>
    <a href="/kendaraan/create" class="btn btn-success">+ Tambah Kendaraan</a>
    <a href="/transaksi" class="btn btn-warning">Data Transaksi</a>
    <a href="/transaksi/masuk" class="btn btn-danger">+ Parkir Masuk</a>
</div>

<!-- Statistik -->
<div class="row">

    <!-- Total Kendaraan -->
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5>Total Kendaraan</h5>
                <h2>{{ $totalKendaraan }}</h2>
            </div>
        </div>
    </div>

    <!-- Sedang Parkir -->
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5>Sedang Parkir</h5>
                <h2>{{ $sedangParkir }}</h2>
            </div>
        </div>
    </div>

    <!-- Total Pendapatan -->
    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5>Total Pendapatan</h5>
                <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

</div>

<!-- Info -->
<div class="card mt-4">
    <div class="card-body">
        <h5>Informasi Sistem</h5>
        <ul>
            <li>Tambah kendaraan untuk mulai</li>
            <li>Gunakan parkir masuk untuk mencatat kendaraan</li>
            <li>Parkir keluar untuk menghitung biaya</li>
            <li>Pembayaran akan menambah total pendapatan</li>
        </ul>
    </div>
</div>

@endsection