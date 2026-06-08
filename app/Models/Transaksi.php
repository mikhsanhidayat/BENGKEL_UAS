<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'no_invoice',
        'tipe_transaksi',
        'pelanggan_id',
        'keluhan',
        'paddock_id',
        'mekanik_id',
        'status_transaksi',
        'total_bayar',
        'total_komisi_mekanik',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function paddock()
    {
        return $this->belongsTo(Paddock::class, 'paddock_id');
    }

    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class, 'mekanik_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}
