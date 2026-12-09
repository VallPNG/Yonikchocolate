<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'metode_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'id_transaksi_gateway',
        'waktu_bayar',
        'dibuat_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'float',
            'waktu_bayar' => 'datetime',
            'dibuat_pada' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
