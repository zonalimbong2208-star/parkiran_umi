@extends('layouts.app')

@section('content')

<h3>Pembayaran</h3>

<form action="/pembayaran/store" method="POST">
    @csrf

    <input type="hidden" name="transaksi_id" value="{{ $transaksi->id }}">
    <input type="hidden" name="durasi" value="{{ $durasi }}">
    <input type="hidden" name="total" value="{{ $total }}">

    <p>Durasi: {{ $durasi }} jam</p>
    <p>Total: Rp {{ $total }}</p>

    <select name="metode" class="form-control mb-2">
        <option value="cash">Cash</option>
        <option value="qris">QRIS</option>
    </select>

    <button class="btn btn-primary">Bayar</button>
</form>

@endsection