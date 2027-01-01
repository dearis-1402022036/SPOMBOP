<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = [
        'user_id',
        'nama_pelanggan',
        'no_hp',
        'no_plat',
        'jenis_kendaraan',
        'tipe_kendaraan',
        'jumlah_voucher',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    public function transaksi()
    {
        return $this->hasMany(TransaksiCuci::class, 'id_pelanggan', 'id_pelanggan');
    }
}