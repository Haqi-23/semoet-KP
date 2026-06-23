<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\PemakaianBahan;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::orderBy('id', 'asc')->get();
        return view('bahans.index', compact('bahans'));
    }

    public function create()
    {
        return view('bahans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_bahan' => 'required|string|max:150',
            'stok' => 'nullable|numeric',
            'satuan' => 'nullable|string|max:50',
            'harga_beli' => 'nullable|numeric',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Bahan::create($data);
        return redirect()->route('bahans.index')->with('success', 'Bahan baku ditambahkan');
    }

    public function edit(Bahan $bahan)
    {
        return view('bahans.edit', compact('bahan'));
    }

    public function update(Request $request, Bahan $bahan)
    {
        $data = $request->validate([
            'nama_bahan' => 'required|string|max:150',
            'stok' => 'nullable|numeric',
            'satuan' => 'nullable|string|max:50',
            'harga_beli' => 'nullable|numeric',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $bahan->update($data);
        return redirect()->route('bahans.index')->with('success', 'Bahan baku diperbarui');
    }

    public function destroy(Bahan $bahan)
    {
        $bahan->delete();
        return redirect()->route('bahans.index')->with('success', 'Bahan baku dihapus');
    }

    public function storeMasuk(Request $request, Bahan $bahan)
    {
        $data = $request->validate([
            'qty' => 'required|numeric|min:0.01',
            'harga' => 'nullable|numeric|min:0',
        ]);

        $tanggal = now();
        $satuan = $bahan->satuan;
        $created_by = auth()->id();

        $keterangan = null;
        if (isset($data['harga'])) {
            // update bahan harga_beli (latest)
            $bahan->harga_beli = $data['harga'];
            $bahan->save();
            $keterangan = 'Harga beli terbaru tercatat';
        }

        PemakaianBahan::create([
            'bahan_id' => $bahan->id,
            'tanggal' => $tanggal,
            'qty' => $data['qty'],
            'satuan' => $satuan,
            'keterangan' => $keterangan,
            'created_by' => $created_by,
        ]);

        $bahan->increment('stok', $data['qty']);

        return redirect()->route('bahans.index')->with('success', 'Bahan masuk dicatat');
    }

    public function storeKeluar(Request $request, Bahan $bahan)
    {
        $data = $request->validate([
            'qty' => 'required|numeric|min:0.01',
        ]);

        if ($bahan->stok < $data['qty']) {
            return redirect()->route('bahans.index')->with('error', 'Stok tidak cukup untuk pengeluaran ini');
        }

        $data['tanggal'] = now();
        $data['satuan'] = $bahan->satuan;
        $data['created_by'] = auth()->id();

        PemakaianBahan::create([
            'bahan_id' => $bahan->id,
            'tanggal' => $data['tanggal'],
            'qty' => -$data['qty'],
            'satuan' => $data['satuan'],
            'created_by' => $data['created_by'],
        ]);

        $bahan->decrement('stok', $data['qty']);

        return redirect()->route('bahans.index')->with('success', 'Bahan keluar dicatat');
    }
}
