<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;


class UserRoleController extends Controller
{
    // Attach role to user
    public function store(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->roles()->attach($request->role_id);

        return response()->json($user->roles, 201);
    }

    // Detach role from user
    public function destroy(User $user, Role $role)
    {
        $user->roles()->detach($role->id);

        return response()->json(null, 204);
    }

    // UserRoleController.php
public function index(User $user)
{
    return response()->json($user->roles);
}

}