<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
  protected $fillable = [
    'judul',
    'deskripsi',
    'pemateri',
    'tanggal',
    'jenis',
    'harga',
    'lokasi_atau_link',
    'kuota',
];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}