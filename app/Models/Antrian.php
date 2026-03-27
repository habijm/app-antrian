<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Pagination\Paginator;

class Antrian extends Model
{
  use HasFactory;

  // field yang boleh mass assignment
  protected $fillable = ['nomor', 'status', 'loket_id', 'kategori'];

  public function loket()
  {
    return $this->belongsTo(\App\Models\Loket::class, 'loket_id');
  }
}
