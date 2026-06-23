<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori;

class MenuController extends Controller
{
    public function index()
    {
        // order by creation (id asc) so numbering follows insertion order, paginate for numbering
        $menus = Menu::with('kategori')->orderBy('id', 'asc')->paginate(15);
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('menus.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_menu' => 'required|string|max:150',
            'harga_jual' => 'required|numeric',
            'harga_beli' => 'nullable|numeric',
            'stok' => 'nullable|numeric',
            'satuan' => 'nullable|string|max:50',
        ]);

        Menu::create($data);
        return redirect()->route('menus.index')->with('success','Menu ditambahkan');
    }

    public function edit(Menu $menu)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('menus.edit', compact('menu','kategoris'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_menu' => 'required|string|max:150',
            'harga_jual' => 'required|numeric',
            'harga_beli' => 'nullable|numeric',
            'stok' => 'nullable|numeric',
            'satuan' => 'nullable|string|max:50',
        ]);

        $menu->update($data);
        return redirect()->route('menus.index')->with('success','Menu diperbarui');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success','Menu dihapus');
    }
}
