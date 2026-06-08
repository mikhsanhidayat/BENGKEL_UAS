<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Mekanik extends Model
{
    use HasFactory;

    protected $table = 'mekaniks';

    protected $fillable = [
        'nama_mekanik',
        'status_hadir',
        'status_kerja',
        'total_komisi',
    ];

    public function getTotalKomisiAttribute($value)
    {
        // Kalkulasi dari transaksi yang sudah selesai
        return Transaksi::where('mekanik_id', $this->id)
                ->where('status_transaksi', 'completed')
                ->where('tipe_transaksi', 'servis')
                ->sum('total_komisi_mekanik');
    }
}
