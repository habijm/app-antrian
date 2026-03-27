<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loket extends Model
{
    protected $fillable = ['nama', 'kategori', 'is_active'];

    public function antrians()
    {
        return $this->hasMany(Antrian::class);
    }

    public function antrianAktif()
    {
        return $this->hasOne(Antrian::class, 'loket_id')
            ->where('status', 'dipanggil')
            ->latest('created_at');
    }
}
