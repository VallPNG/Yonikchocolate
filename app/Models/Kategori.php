<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    /**
     * Accessor kode_kategori berformat KAT-01, KAT-02, dst.
     */
    public function getKodeKategoriAttribute(): string
    {
        return 'KAT-' . str_pad((string) $this->id_kategori, 2, '0', STR_PAD_LEFT);
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori', 'id_kategori');
    }
}
