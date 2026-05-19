<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use App\Models\DetailPenerimaan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaan = Penerimaan::with('detail.barang')->latest()->paginate(10);
        return view('penerimaan.index', compact('penerimaan'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('penerimaan.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_nota' => 'required|unique:penerimaan',
            'tanggal'    => 'required|date',
            'barang_id'  => 'required|array',
            'qty'        => 'required|array',
        ]);

        $penerimaan = Penerimaan::create([
            'nomor_nota'  => $request->nomor_nota,
            'tanggal'     => $request->tanggal,
            'supplier'    => $request->supplier,
            'keterangan'  => $request->keterangan,
        ]);

        foreach ($request->barang_id as $i => $barang_id) {
            DetailPenerimaan::create([
                'penerimaan_id' => $penerimaan->id,
                'barang_id'     => $barang_id,
                'qty'           => $request->qty[$i],
                'harga_satuan'  => $request->harga_satuan[$i] ?? null,
            ]);

            // Update stok barang
            $barang = Barang::find($barang_id);
            $barang->stok += $request->qty[$i];
            $barang->save();
        }

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil disimpan!');
    }

    public function destroy(Penerimaan $penerimaan)
{
    $penerimaan->detail()->delete();
    $penerimaan->delete();
    return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil dihapus!');
}
public function show(Penerimaan $penerimaan)
{
    $penerimaan->load('detail.barang');
    return view('penerimaan.show', compact('penerimaan'));
}
}