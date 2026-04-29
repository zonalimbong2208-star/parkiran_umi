@extends('layouts.app')

@section('content')

<h3>Data Kendaraan</h3>

<a href="/kendaraan/create" class="btn btn-primary mb-3">+ Tambah Kendaraan</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Plat Nomor</th>
            <th>Jenis</th>
            <th>Merk</th>
            <th>Warna</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->plat_nomor }}</td>
            <td>{{ $d->jenis }}</td>
            <td>{{ $d->merk }}</td>
            <td>{{ $d->warna }}</td>
            <td>
                <a href="/kendaraan/edit/{{ $d->id }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="/kendaraan/delete/{{ $d->id }}" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection