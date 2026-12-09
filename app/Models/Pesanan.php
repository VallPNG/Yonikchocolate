<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'kode_pesanan',
        'id_pengguna',
        'nama_penerima',
        'no_telepon',
        'alamat_pengiriman',
        'catatan',
        'total_harga',
        'status_pesanan',
        'batas_bayar',
        'tanggal_pesanan',
        'diubah_pada',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'float',
            'batas_bayar' => 'datetime',
            'tanggal_pesanan' => 'datetime',
            'diubah_pada' => 'datetime',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}
