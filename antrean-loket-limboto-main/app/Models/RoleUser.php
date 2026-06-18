<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi Tabel Role_Users -> Users
    public function hasUser()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    // Relasi Tabel Role_Users -> Roles
    public function hasRole()
    {
        return $this->belongsTo(Role::class, 'roles_id');
    }

    // Relasi Tabel Role_Users -> Lokets
    public function hasLoket()
    {
        return $this->belongsTo(Loket::class, 'lokets_id');
    }
}
