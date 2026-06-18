<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loket extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi Table Lokets -> Antreans
    public function hasAntrean()
    {
        return $this->hasOne(Antrean::class);
    }

    // Relasi Table Lokets -> Antreans
    public function antreans()
    {
        return $this->hasMany(Antrean::class, 'loket_id', 'id');
    }

    // Relasi Table Lokets -> Role_Users
    public function hasRoleUser()
    {
        return $this->hasOne(Role_User::class);
    }

    public function antreanAktif()
    {
        return $this->antreans->where('date', '=', Carbon::now()->toDateString())->where('status', 'sedang berlangsung')->first();
    }
}
