@extends('layouts.app')

@section('content')

<h3>Parkir Masuk</h3>

<form action="/transaksi/store" method="POST">
    @csrf

    <select name="kendaraan_id" class="form-control mb-2">
        @foreach($kendaraan as $k)
        <option value="{{ $k->id }}">{{ $k->plat_nomor }}</option>
        @endforeach
    </select>

    <button class="btn btn-success">Masuk</button>
</form>

@endsection