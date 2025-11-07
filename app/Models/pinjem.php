<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjem extends Model
{
    use HasFactory;

    protected $table = 'pinjaman';

    protected $fillable = [
        'user_id',
        'jumlah',
        'bunga',
        'tenor_bulan',
        'angsuran_bulanan',
        'mulai',
        'selesai',
        'tujuan',
        'status',
        'disetujui_pada',
        'disetujui_oleh',
        'ditolak_pada',
        'ditolak_oleh',
        'alasan_ditolak',
        'fee'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'bunga' => 'decimal:2',
        'angsuran_bulanan' => 'decimal:2',
        'fee' => 'decimal:2',
        'mulai' => 'datetime',
        'selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cicilan()
    {
        return $this->hasMany(Cicilan::class, 'pinjaman_id');
    }

    public function getWarnaStatusAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'disetujui' => 'success',
            'ditolak' => 'danger',
            'selesai' => 'info',
            default => 'secondary'
        };
    }
}