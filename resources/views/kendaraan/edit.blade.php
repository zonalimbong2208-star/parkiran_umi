@extends('layouts.app')

@section('content')

<h3>Edit Kendaraan</h3>

<form action="/kendaraan/update/{{ $data->id }}" method="POST">
    @csrf

    <div class="mb-2">
        <label>Plat Nomor</label>
        <input type="text" name="plat_nomor" value="{{ $data->plat_nomor }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Jenis</label>
        <select name="jenis" class="form-control">
            <option value="motor" {{ $data->jenis == 'motor' ? 'selected' : '' }}>Motor</option>
            <option value="mobil" {{ $data->jenis == 'mobil' ? 'selected' : '' }}>Mobil</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Merk</label>
        <input type="text" name="merk" value="{{ $data->merk }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Warna</label>
        <input type="text" name="warna" value="{{ $data->warna }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection