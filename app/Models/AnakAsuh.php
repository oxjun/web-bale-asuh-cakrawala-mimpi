<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnakAsuh extends Model
{
    use HasFactory;

    protected $table = 'anak_asuh';

    protected $primaryKey = 'id_anak';

    protected $fillable = [
        'nama_anak',
        'tanggal_lahir',
        'jenis_kelamin',
        'tanggal_masuk',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_masuk' => 'date',
        ];
    }

    public function getUmurAttribute(): ?int
    {
        return $this->tanggal_lahir?->age;
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_anak', 'id_anak');
    }

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class, 'id_anak', 'id_anak');
    }
}