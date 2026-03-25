<?php

namespace App\Models;

use App\Models\role;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
