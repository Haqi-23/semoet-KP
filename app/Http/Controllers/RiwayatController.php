<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = Penjualan::with('detail.menu')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10);
        return view('riwayat.index', compact('riwayat'));
    }
}
