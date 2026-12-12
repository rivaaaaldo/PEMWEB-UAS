<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    const UPDATED_AT = null;

    protected $fillable = [
        'id_peminjam',
        'id_barang',
        'waktu_ambil',
        'waktu_kembali',
        'status',
    ];

    protected $casts = [
        'waktu_ambil' => 'datetime',
        'waktu_kembali' => 'datetime',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function peminjam(): BelongsTo
    {
        return $this->belongsTo(Peminjam::class, 'id_peminjam', 'id_peminjam');
    }

    public function logStatus(): HasMany
    {
        return $this->hasMany(LogStatusTransaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
