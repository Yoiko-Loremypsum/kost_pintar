<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiTransfer extends Model
{
    use HasFactory;

    protected $table = 'bukti_transfer';

    protected $fillable = [
        'tagihan_id',
        'file_bukti',
        'tanggal_upload',
    ];

    protected $casts = [
        'tanggal_upload' => 'date',
    ];

    // Relationships
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    // Accessor: URL file
    public function getUrlBuktiAttribute(): string
    {
        return asset('storage/' . $this->file_bukti);
    }

    public function getExtensionAttribute(): string
    {
        return strtolower(pathinfo($this->file_bukti, PATHINFO_EXTENSION));
    }

    public function isImage(): bool
    {
        return in_array($this->extension, ['jpg', 'jpeg', 'png']);
    }
}
