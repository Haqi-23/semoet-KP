<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StoreProfile;

class ProfilController extends Controller
{
    public function index()
    {
        $profile = StoreProfile::first() ?? StoreProfile::create([]);
        return view('profil.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_toko' => 'required|string|max:150',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'jam_operasional' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'footer_terima_kasih' => 'nullable|string|max:255',
            'rekening_bank' => 'nullable|string',
        ]);

        $profile = StoreProfile::first();
        if (! $profile) {
            $profile = StoreProfile::create($data);
        } else {
            $profile->update($data);
        }

        return redirect()->route('profil')->with('success', 'Profil toko berhasil diperbarui.');
    }
}
