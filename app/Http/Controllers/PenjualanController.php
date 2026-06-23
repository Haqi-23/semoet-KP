<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Menu;
use App\Models\PemakaianBahan;
use App\Models\StoreProfile;

class PenjualanController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('nama_menu')->get();
        $profile = StoreProfile::first();
        return view('penjualan.index', compact('menus', 'profile'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.catatan' => 'nullable|string|max:255',
            'metode_pembayaran' => 'nullable|string|max:50',
            'rekening' => 'nullable|string|max:100|required_if:metode_pembayaran,Transfer',
        ]);

        $userId = Auth::id();

        try {
            Log::debug('Penjualan store payload', $request->all());

            $penjualan = DB::transaction(function () use ($data, $userId) {
            $total = 0;
            $penjualan = Penjualan::create([
                'user_id' => $userId,
                'tanggal' => now(),
                'metode_pembayaran' => $data['metode_pembayaran'] ?? null,
                'rekening' => $data['rekening'] ?? null,
                'total' => 0,
            ]);

            foreach ($data['items'] as $it) {
                $menu = Menu::lockForUpdate()->findOrFail($it['menu_id']);
                $qty = $it['qty'];
                $harga = $menu->harga_jual;
                $subtotal = $harga * $qty;

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                    'catatan' => $it['catatan'] ?? null,
                ]);

                // Kurangi stok menu
                $menu->stok = max(0, $menu->stok - $qty);
                $menu->save();


                $total += $subtotal;
            }

            $penjualan->total = $total;
            $penjualan->save();

            return $penjualan;
            });
        } catch (\Exception $e) {
            Log::error('Penjualan store failed: '.$e->getMessage(), ['exception' => $e]);
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Server error: '.$e->getMessage()], 500);
            }
            return redirect()->route('penjualan.index')->with('error', 'Gagal menyimpan transaksi. '.$e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'penjualan_id' => $penjualan->id], 201);
        }

        return redirect()->route('penjualan.index')->with('success', 'Transaksi berhasil disimpan.');
    }
}
