<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promosi extends Model
{
    protected $table = 'promosi';
    protected $primaryKey = 'id_promosi';
    public $timestamps = false;

    protected $fillable = [
        'id_produk',
        'judul_promosi',
        'deskripsi',
        'jenis_diskon',
        'nilai_diskon',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'dibuat_pada',
    ];

    protected function casts(): array
    {
        return [
            'nilai_diskon' => 'float',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'dibuat_pada' => 'datetime',
        ];
    }

    public function produkUtama(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function produk(): BelongsToMany
    {
        return $this->belongsToMany(
            Produk::class,
            'promosi_produk',
            'id_promosi',
            'id_produk'
        );
    }
}
