<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
    use HasFactory;

    protected $table = 'servis';

    protected $fillable = [
        'pelanggan_id',
        'nomor_tiket',
        'keluhan_kerusakan',
        'status_servis',
        'total_biaya',
        'status_konfirmasi_biaya',
        'catatan_biaya',
        'status_pembayaran',
        'metode_pembayaran',
    ];

    protected $casts = [
        'total_biaya' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function antreanPrioritas()
    {
        return $this->hasOne(AntreanPrioritas::class, 'servis_id');
    }
}
