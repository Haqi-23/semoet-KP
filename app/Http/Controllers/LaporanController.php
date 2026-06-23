<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from', now()->subDays(7)->toDateString());
        $to = $request->query('to', now()->toDateString());
        $laporan = Penjualan::whereBetween('tanggal', [$from.' 00:00:00', $to.' 23:59:59'])->orderBy('tanggal')->paginate(10);
        return view('laporan.index', compact('laporan', 'from', 'to'));
    }

    
}
