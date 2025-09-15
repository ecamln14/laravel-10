<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // kolom yg boleh diisi
    protected $fillable = ['name'];

    // Relasi ke users (pivot: user_role)
public function users()
{
    return $this->belongsToMany(User::class, 'user_role')
                ->using(UserRole::class)
                ->withTimestamps();
}

public function modules()
{
    return $this->belongsToMany(Module::class, 'role_permission')
                ->using(RolePermission::class)
                ->withTimestamps();
}
}