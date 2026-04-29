<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;

class KendaraanController extends Controller
{
    public function index()
    {
        $data = Kendaraan::all();
        return view('kendaraan.index', compact('data'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        Kendaraan::create([
            'user_id' => \App\Models\User::first()->id,
            'plat_nomor' => $request->plat_nomor,
            'jenis' => $request->jenis,
            'merk' => $request->merk,
            'warna' => $request->warna
        ]);

        return redirect('/kendaraan');
    }

    public function edit($id)
    {
        $data = Kendaraan::find($id);
        return view('kendaraan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Kendaraan::find($id);

        $data->update([
            'plat_nomor' => $request->plat_nomor,
            'jenis' => $request->jenis,
            'merk' => $request->merk,
            'warna' => $request->warna
        ]);

        return redirect('/kendaraan');
    }

    public function destroy($id)
    {
        $data = Kendaraan::find($id);
        $data->delete();

        return redirect('/kendaraan');
    }
}