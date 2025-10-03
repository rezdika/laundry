<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'id_member',
        'id_outlet',
        'id_user',
        'kode_invoice',
        'tgl',
        'biaya_tambahan', // tambahkan ini
        'diskon',         // tambahkan ini
        'pajak',
        'batas_waktu',
        'status',
        'dibayar'
    ];

    public function member()
    {
        return $this->belongsTo(\App\Models\Member::class, 'id_member');
    }
    public function outlet()
    {
        return $this->belongsTo(\App\Models\Outlet::class, 'id_outlet');
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_user');
    }
    // app/Models/Transaksi.php
    public function detailTransaksis()
    {
        return $this->hasMany(\App\Models\DetailTransaksi::class, 'id_transaksi');
    }

    public function details()
    {
        return $this->hasMany(\App\Models\DetailTransaksi::class, 'id_transaksi');
    }


}
