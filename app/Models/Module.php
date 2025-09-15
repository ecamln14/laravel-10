<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = ['name', 'description'];

    // Relasi ke Role (pivot: role_permission)
    public function roles()
{
    return $this->belongsToMany(Role::class, 'role_permission')
                ->using(RolePermission::class)
                ->withTimestamps();
}

}
