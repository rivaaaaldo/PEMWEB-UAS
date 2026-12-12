<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogStatusTransaksi extends Model
{
    protected $table = 'log_status_transaksi';

    protected $primaryKey = 'id_log';

    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'status_lama',
        'status_baru',
        'aktor',
        'waktu_ubah',
    ];

    protected $casts = [
        'waktu_ubah' => 'datetime',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
