<?php

namespace App\Http\Controllers;

use App\Models\User;

class PenggunaController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(20);
        return view('pengguna.index', compact('users'));
    }
}
