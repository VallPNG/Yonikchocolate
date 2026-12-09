<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    /**
     * Nama tabel yang digunakan oleh model ini.
     *
     * @var string
     */
    protected $table = 'pengguna';

    /**
     * Primary key tabel pengguna.
     *
     * @var string
     */
    protected $primaryKey = 'id_pengguna';

    /**
     * Nonaktifkan timestamp otomatis Laravel (created_at / updated_at).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'nama_lengkap',
        'no_telepon',
        'alamat',
        'peran',
        'percobaan_gagal',
        'terkunci_sampai',
        'dibuat_pada',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password_hash',
    ];

    /**
     * Konversi tipe data atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'percobaan_gagal' => 'integer',
            'terkunci_sampai' => 'datetime',
            'dibuat_pada' => 'datetime',
        ];
    }

    /**
     * Mengembalikan kolom password_hash untuk proses autentikasi Laravel.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /**
     * Nonaktifkan penyimpanan remember_token ke database karena tabel pengguna
     * mengikuti skema kolom tetap tanpa kolom remember_token.
     */
    public function getRememberToken(): ?string
    {
        return null;
    }

    public function setRememberToken($value): void
    {
        // Tidak ada kolom remember_token pada tabel pengguna.
    }

    public function getRememberTokenName(): string
    {
        return '';
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna', 'id_pengguna');
    }

    public function keranjang(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'id_pengguna', 'id_pengguna');
    }
}
