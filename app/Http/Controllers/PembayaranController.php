<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    public function bayar($id)
    {
        $transaksi = Transaksi::find($id);

        $durasi = Carbon::parse($transaksi->waktu_masuk)
            ->diffInHours($transaksi->waktu_keluar);

        $total = $durasi * 2000;

        return view('pembayaran.bayar', compact('transaksi', 'durasi', 'total'));
    }

    public function store(Request $request)
    {
        Pembayaran::create([
            'transaksi_id' => $request->transaksi_id,
            'durasi' => $request->durasi,
            'total_bayar' => $request->total,
            'metode' => $request->metode,
            'status' => 'lunas'
        ]);

        return redirect('/transaksi');
    }
}