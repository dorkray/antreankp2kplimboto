<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi Tabel Role -> Role_Users
    public function hasRoleUser()
    {
        return $this->hasOne(Role_User::class);
    }
}
