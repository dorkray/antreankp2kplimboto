<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi Table Layanans -> Antreans
    public function hasAntreanLayanan()
    {
        return $this->hasOne(Layanan::class);
    }
}
