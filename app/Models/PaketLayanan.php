<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';
    protected $primaryKey = 'id_paket';
    protected $fillable = [
        'nama_paket',
        'harga_motor',
        'harga_mobil',
    ];

    public function transaksi()
    {
        return $this->hasMany(TransaksiCuci::class, 'id_paket', 'id_paket');
    }
}