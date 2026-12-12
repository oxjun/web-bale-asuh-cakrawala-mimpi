<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'order_id',
        'nama_donatur',
        'email',
        'jumlah',
        'keterangan',
        'id_anak',
        'status',
        'payment_type',
        'transaction_id',
        'snap_token',
    ];

    public function anakAsuh(): BelongsTo
    {
        return $this->belongsTo(AnakAsuh::class, 'id_anak', 'id_anak');
    }

    public function donasi(): HasOne
    {
        return $this->hasOne(Donasi::class, 'id_transaksi', 'id');
    }
}