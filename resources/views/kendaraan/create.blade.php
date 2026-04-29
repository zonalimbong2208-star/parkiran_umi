@extends('layouts.app')

@section('content')

<h3>Tambah Kendaraan</h3>

<form action="/kendaraan/store" method="POST">
    @csrf

    <div class="mb-2">
        <label>Plat Nomor</label>
        <input type="text" name="plat_nomor" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Jenis</label>
        <select name="jenis" class="form-control">
            <option value="motor">Motor</option>
            <option value="mobil">Mobil</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Merk</label>
        <input type="text" name="merk" class="form-control">
    </div>

    <div class="mb-2">
        <label>Warna</label>
        <input type="text" name="warna" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

@endsection