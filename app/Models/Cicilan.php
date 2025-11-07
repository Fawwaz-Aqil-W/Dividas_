<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cicilan extends Model
{
    use HasFactory;

    protected $table = 'cicilan';

    protected $fillable = [
        'pinjaman_id',
        'jumlah',
        'jatuh_tempo',
        'dibayar_pada',
        'bukti_pembayaran',
        'status',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'jatuh_tempo' => 'datetime',
        'dibayar_pada' => 'datetime',
    ];

    public function pinjaman()
    {
        return $this->belongsTo(Pinjem::class, 'pinjaman_id');
    }
}