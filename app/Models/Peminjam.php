<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peminjam extends Model
{
    protected $table = 'peminjam';

    protected $primaryKey = 'id_peminjam';

    const UPDATED_AT = null;

    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
        'no_hp',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_peminjam', 'id_peminjam');
    }
}
