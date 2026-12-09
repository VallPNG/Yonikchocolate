<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'kadar_kakao',
        'asal_kakao',
        'label_badge',
        'harga',
        'stok',
        'foto',
        'unggulan',
        'dibuat_pada',
        'diubah_pada',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'float',
            'stok' => 'integer',
            'unggulan' => 'boolean',
            'dibuat_pada' => 'datetime',
            'diubah_pada' => 'datetime',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function promosi(): BelongsToMany
    {
        return $this->belongsToMany(
            Promosi::class,
            'promosi_produk',
            'id_produk',
            'id_promosi'
        );
    }

    public function promosiAktif(): BelongsToMany
    {
        return $this->promosi()
            ->where('status', 'aktif')
            ->whereDate('tanggal_selesai', '>=', now()->toDateString());
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    /**
     * Menghitung harga setelah diskon berdasarkan promosi aktif pertama (jika ada).
     */
    public function getHargaDiskonAttribute(): float
    {
        $promo = $this->relationLoaded('promosiAktif')
            ? $this->promosiAktif->first()
            : $this->promosiAktif()->first();

        if (! $promo) {
            return (float) $this->harga;
        }

        if ($promo->jenis_diskon === 'persentase') {
            $potongan = $this->harga * ($promo->nilai_diskon / 100);
            return max(0.0, (float) round($this->harga - $potongan));
        }

        return max(0.0, (float) ($this->harga - $promo->nilai_diskon));
    }

    /**
     * Mengembalikan persentase diskon (jika ada promosi aktif).
     */
    public function getPersenDiskonAttribute(): int
    {
        if ($this->harga <= 0 || $this->harga_diskon >= $this->harga) {
            return 0;
        }

        return (int) round((($this->harga - $this->harga_diskon) / $this->harga) * 100);
    }
}
