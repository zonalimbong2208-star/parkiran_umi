@extends('layouts.app')

@section('content')

<h3>Data Transaksi</h3>

<a href="/transaksi/masuk" class="btn btn-primary mb-3">+ Parkir Masuk</a>

<table class="table table-bordered">
    <tr>
        <th>Plat</th>
        <th>Masuk</th>
        <th>Keluar</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->kendaraan->plat_nomor }}</td>
        <td>{{ $d->waktu_masuk }}</td>
        <td>{{ $d->waktu_keluar ?? '-' }}</td>
        <td>{{ $d->status }}</td>
        <td>
            @if($d->status == 'parkir')
            <a href="/transaksi/keluar/{{ $d->id }}" class="btn btn-danger btn-sm">Keluar</a>
            @endif
        </td>
    </tr>
    @endforeach

</table>

@endsection