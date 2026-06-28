<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';

    // Status constants
    const STATUS_BELUM_LUNAS          = 'Belum Lunas';
    const STATUS_MENUNGGU_VERIFIKASI  = 'Menunggu Verifikasi';
    const STATUS_LUNAS                = 'Lunas';

    protected $fillable = [
        'penghuni_id',
        'bulan',
        'tahun',
        'harga_dasar',
        'total_biaya_alat',
        'total_tagihan',
        'status',
        'tanggal_lunas',
    ];

    protected $casts = [
        'tanggal_lunas' => 'date',
    ];

    // Relationships
    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function buktiTransfer()
    {
        return $this->hasOne(BuktiTransfer::class);
    }

    // Accessors
    public function getTotalTagihanFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_tagihan, 0, ',', '.');
    }

    public function getHargaDasarFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_dasar, 0, ',', '.');
    }

    public function getTotalBiayaAlatFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_biaya_alat, 0, ',', '.');
    }

    public function isBelumLunas(): bool
    {
        return $this->status === self::STATUS_BELUM_LUNAS;
    }

    public function isMenungguVerifikasi(): bool
    {
        return $this->status === self::STATUS_MENUNGGU_VERIFIKASI;
    }

    public function isLunas(): bool
    {
        return $this->status === self::STATUS_LUNAS;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BELUM_LUNAS         => 'danger',
            self::STATUS_MENUNGGU_VERIFIKASI => 'warning',
            self::STATUS_LUNAS               => 'success',
            default                           => 'secondary',
        };
    }

    public function getBulanTahunAttribute(): string
    {
        return $this->bulan . ' ' . $this->tahun;
    }
}
