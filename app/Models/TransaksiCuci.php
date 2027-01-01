<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiCuci extends Model
{
    protected $table = 'transaksi_cuci';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'no_transaksi',
        'id_pelanggan',
        'id_paket',
        'no_antrean',
        'harga_satuan',
        'klaim_voucher',
        'voucher_perubahan',
        'sisa_voucher',
        'total_bayar',
        'metode_pembayaran',
        'uang_diterima',
        'kembalian',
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