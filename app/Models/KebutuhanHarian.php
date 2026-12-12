<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KebutuhanHarian extends Model
{
    use HasFactory;

    protected $table = 'kebutuhan_harian';

    protected $primaryKey = 'id_kebutuhan';

    protected $fillable = [
        'id_user',
        'nama_kebutuhan',
        'kategori',
        'jumlah',
        'status',
        'tanggal_input',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_input' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}