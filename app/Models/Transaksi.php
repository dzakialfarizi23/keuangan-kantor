<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'jenis',
        'lingkup',
        'jumlah',
        'tanggal',
        'bentuk',
        'deskripsi',
        'kategori',
        'bukti',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'integer',
    ];
}
