<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    use HasFactory;

    protected $table = 'penghuni';

    protected $fillable = [
        'user_id',
        'kamar_id',
        'nama',
        'nomor_hp',
        'alamat',
        'tanggal_masuk',
        'alat_tambahan',
    ];

    protected $casts = [
        'alat_tambahan' => 'array',
        'tanggal_masuk' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }

    // Accessor: total biaya alat tambahan
    public function getTotalBiayaAlatAttribute(): int
    {
        if (empty($this->alat_tambahan)) {
            return 0;
        }
        return array_sum(array_column($this->alat_tambahan, 'biaya'));
    }

    public function getTotalBiayaAlatFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_biaya_alat, 0, ',', '.');
    }
}
