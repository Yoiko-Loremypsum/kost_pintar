<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoFasilitas extends Model
{
    use HasFactory;

    protected $table = 'foto_fasilitas';

    protected $fillable = [
        'kamar_id',
        'nama_foto',
        'path_foto',
    ];

    // Relationships
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    // Get URL foto
    public function getUrlFotoAttribute(): string
    {
        return asset('storage/' . $this->path_foto);
    }
}
