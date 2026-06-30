<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    public $timestamps = false;

    protected $fillable = [
        'nomor_kamar',
        'lantai',
        'harga',
        'status_kamar',
        'urutan',
        'gambar',
        'spesifikasi', // Kolom baru
        'fasilitas',   // Kolom baru
    ];

    public function scopeLantai($query, $lantai)
    {
        return $query->where('lantai', $lantai);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status_kamar', $status);
    }
}