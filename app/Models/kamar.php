<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $fillable = [
        'nomor_kamar',
        'harga_dasar',
        'deskripsi',
        'status_kamar',
    ];

    // Relationships
    public function fotoFasilitas()
    {
        return $this->hasMany(FotoFasilitas::class);
    }

    public function penghuni()
    {
        return $this->hasOne(Penghuni::class);
    }

    // Accessors
    public function getHargaDasarFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_dasar, 0, ',', '.');
    }

    public function isKosong(): bool
    {
        return $this->status_kamar === 'Kosong';
    }
}
