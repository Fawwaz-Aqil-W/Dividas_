<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekber extends Model
{
    use HasFactory;

    protected $table = 'rekber';

    protected $fillable = [
        'pembeli_id',
        'penjual_id',
        'jumlah',
        'fee',
        'deskripsi_barang',
        'status', // pending, bayar, kirim, selesai, dibatalkan
        'bukti_pembayaran',
        'bukti_pengiriman',
        'selesai_pada',
        'dibatalkan_pada',
        'alasan_dibatalkan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'fee' => 'decimal:2',
        'selesai_pada' => 'datetime',
        'dibatalkan_pada' => 'datetime',
    ];

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }
}