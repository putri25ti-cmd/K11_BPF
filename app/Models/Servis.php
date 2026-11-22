<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Servis extends Model
{
    use HasFactory;

    protected $table = 'servis'; // Sesuaikan dengan nama tabel di database kamu
    protected $guarded = ['id'];

    // Relasi: 1 data servis dimiliki oleh 1 pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function antreanPrioritas()
    {
    return $this->hasOne(AntreanPrioritas::class, 'servis_id');
    }
}
