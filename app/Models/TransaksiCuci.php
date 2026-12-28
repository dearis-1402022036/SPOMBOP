<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiCuci extends Model
{
    protected $table = 'transaksi_cuci';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'id_pelanggan',
        'id_paket',
        'no_antrean',
        'harga_satuan',
        'klaim_voucher',
        'total_bayar',
        'status_pengerjaan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function paket()
    {
        return $this->belongsTo(PaketLayanan::class, 'id_paket', 'id_paket');
    }
}