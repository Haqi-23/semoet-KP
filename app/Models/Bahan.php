<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $table = 'bahans';

    protected $fillable = [
        'nama_bahan',
        'stok',
        'satuan',
        'harga_beli',
        'keterangan',
    ];

    public function pemakaian()
    {
        return $this->hasMany(PemakaianBahan::class, 'bahan_id');
    }
}
