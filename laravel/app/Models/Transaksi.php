<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'kode_transaksi',
        'gerobak_id',
        'user_id',
        'items',
        'total_harga',
        'metode_pembayaran',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    public function gerobak()
    {
        return $this->belongsTo(Gerobak::class, 'gerobak_id', 'id_gerobak');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}