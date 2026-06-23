<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreProfile extends Model
{
    use HasFactory;

    protected $table = 'store_profiles';

    protected $fillable = [
        'nama_toko',
        'alamat',
        'telepon',
        'email',
        'jam_operasional',
        'deskripsi',
        'footer_terima_kasih',
        'rekening_bank',
    ];
}
