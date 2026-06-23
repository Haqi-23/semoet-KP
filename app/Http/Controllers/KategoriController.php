<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        // order by creation (id asc) so numbering follows insertion order and paginate
        $kategoris = Kategori::orderBy('id', 'asc')->paginate(15);
        return view('kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategoris.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama_kategori' => 'required|string|max:100']);
        Kategori::create($data);
        return redirect()->route('kategoris.index')->with('success','Kategori ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate(['nama_kategori' => 'required|string|max:100']);
        $kategori->update($data);
        return redirect()->route('kategoris.index')->with('success','Kategori diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategoris.index')->with('success','Kategori dihapus');
    }
}
