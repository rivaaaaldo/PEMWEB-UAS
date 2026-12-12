<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    const UPDATED_AT = null;

    protected $fillable = [
    'kode_aset',
    'nama_barang',
    'kategori',
    'id_kategori',
    'foto_barang',
    'kondisi',
    'status_aktif',
    ];

    public function relasiKategori(): BelongsTo
    {
    return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_barang', 'id_barang');
    }
}
