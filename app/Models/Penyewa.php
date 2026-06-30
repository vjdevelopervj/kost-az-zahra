<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    protected $table = 'penyewa';
    protected $primaryKey = 'id_penyewa';
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nama', 'no_hp', 'alamat', 'status_penyewa'];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_penyewa', 'id_penyewa');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_penyewa', 'aktif');
    }

    public function scopeNonaktif($query)
    {
        return $query->where('status_penyewa', 'nonaktif');
    }
}