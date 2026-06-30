<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    // 👇 Tambahkan baris ini untuk memberitahu Laravel bahwa tabel ini tidak punya created_at & updated_at
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password'
    ];
}