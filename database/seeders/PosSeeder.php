<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;

class PosSeeder extends Seeder
{
    public function run(): void
    {
        $kat = Kategori::create(['nama_kategori' => 'Minuman']);

        $b1 = Bahan::create(['nama_bahan' => 'Biji Kopi', 'stok' => 1000, 'satuan' => 'gram', 'harga_beli' => 50000]);
        $b2 = Bahan::create(['nama_bahan' => 'Susu', 'stok' => 500, 'satuan' => 'ml', 'harga_beli' => 10000]);

        $m1 = Menu::create(['kategori_id' => $kat->id, 'nama_menu' => 'Kopi Susu', 'harga_beli' => 5000, 'harga_jual' => 15000, 'stok' => 100, 'satuan' => 'pcs']);
        $m2 = Menu::create(['kategori_id' => $kat->id, 'nama_menu' => 'Espresso', 'harga_beli' => 3000, 'harga_jual' => 12000, 'stok' => 80, 'satuan' => 'pcs']);

        // sample penjualan
        $pen = Penjualan::create(['user_id' => 1, 'tanggal' => now(), 'metode_pembayaran' => 'Tunai', 'total' => 30000]);
        DetailPenjualan::create(['penjualan_id' => $pen->id, 'menu_id' => $m1->id, 'qty' => 2, 'harga' => 15000, 'subtotal' => 30000]);
    }
}
