<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::with('kendaraan')->get();
        return view('transaksi.index', compact('data'));
    }

    public function masuk()
    {
        $kendaraan = Kendaraan::all();
        return view('transaksi.masuk', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        Transaksi::create([
            'kendaraan_id' => $request->kendaraan_id,
            'waktu_masuk' => Carbon::now(),
            'status' => 'parkir'
        ]);

        return redirect('/transaksi');
    }

    public function keluar($id)
    {
        $data = Transaksi::find($id);
        $data->update([
            'waktu_keluar' => Carbon::now(),
            'status' => 'selesai'
        ]);

        return redirect('/pembayaran/'.$id);
    }
}