<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Module;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    // Attach module to role
    public function store(Request $request, Role $role)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
        ]);

        $role->modules()->attach($request->module_id);

        return response()->json($role->modules, 201);
    
    }
    public function index(Role $role)
{
    return response()->json($role->modules);
}


    // Detach module from role
    public function destroy(Role $role, Module $module)
    {
        $role->modules()->detach($module->id);

        return response()->json(null, 204);
    }
}