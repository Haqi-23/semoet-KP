<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Bahan;
use App\Models\Menu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $start = Carbon::now()->startOfDay();
        $end = Carbon::now()->endOfDay();

        $totalPenjualan = Penjualan::whereBetween('tanggal', [$start, $end])->sum('total');
        $transaksi = Penjualan::whereBetween('tanggal', [$start, $end])->count();
        $produkTerjual = DetailPenjualan::whereHas('penjualan', function ($q) use ($start, $end) {
            $q->whereBetween('tanggal', [$start, $end]);
        })->sum('qty');
        $stokMenipis = Bahan::where('stok', '<', 100)->count();

        $topProducts = DetailPenjualan::select('menu_id')
            ->selectRaw('SUM(qty) as total_qty')
            ->whereHas('penjualan', function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('menu')
            ->get()
            ->map(function ($detail) {
                return [
                    'name' => $detail->menu?->nama_menu ?? 'Menu Tidak Diketahui',
                    'count' => $detail->total_qty,
                ];
            });

        if ($topProducts->isEmpty()) {
            $topProducts = collect([
                ['name' => 'Kopi Susu', 'count' => 35],
                ['name' => 'Mie Goreng', 'count' => 28],
                ['name' => 'Es Teh Manis', 'count' => 22],
                ['name' => 'Roti Bakar', 'count' => 18],
                ['name' => 'Cappuccino', 'count' => 14],
            ]);
        }

        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $labels[] = $d->format('Y-m-d');
            $data[] = Penjualan::whereDate('tanggal', $d)->sum('total');
        }

        return view('dashboard.index', compact('totalPenjualan', 'transaksi', 'produkTerjual', 'stokMenipis', 'labels', 'data', 'topProducts'));
    }
}
