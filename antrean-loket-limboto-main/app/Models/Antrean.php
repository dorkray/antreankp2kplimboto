<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrean extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi Table Antreans -> Lokets
    public function hasAntrean()
    {
        return $this->belongsTo(Loket::class, 'loket_id');
    }

    // Relasi Table Antreans -> Layanans
    public function hasLayanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    // Relasi Table Antreans -> Users
    public function hasPegawai()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
