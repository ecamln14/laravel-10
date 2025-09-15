<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        return Module::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:modules',
            'description' => 'nullable|string',
        ]);

        $module = Module::create($request->all());

        return response()->json($module, 201);
    }

    public function show(Module $module)
    {
        return $module;
    }

    public function update(Request $request, Module $module)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255|unique:modules,name,' . $module->id,
            'description' => 'nullable|string',
        ]);

        $module->update($request->all());

        return $module;
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return response()->json(null, 204);
    }
}