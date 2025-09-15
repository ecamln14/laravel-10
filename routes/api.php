<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\RolePermissionController;

// Users
Route::apiResource('users', UserController::class);
Route::post('users/{user}/roles', [UserRoleController::class, 'store']);
Route::delete('users/{user}/roles/{role}', [UserRoleController::class, 'destroy']);

// Roles
Route::apiResource('roles', RoleController::class);
Route::post('roles/{role}/modules', [RolePermissionController::class, 'store']);
Route::delete('roles/{role}/modules/{module}', [RolePermissionController::class, 'destroy']);

// Modules
Route::apiResource('modules', ModuleController::class);

//User-Roles
Route::get('users/{user}/roles', [UserRoleController::class, 'index']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('roles/{role}/modules', [RolePermissionController::class, 'store']);
Route::delete('roles/{role}/modules/{module}', [RolePermissionController::class, 'destroy']);
Route::get('roles/{role}/modules', [RolePermissionController::class, 'index']);

// User Roles
Route::get('users/{user}/roles', [UserRoleController::class, 'index']); // ambil semua role user
Route::post('users/{user}/roles', [UserRoleController::class, 'store']); // tambah role
Route::delete('users/{user}/roles/{role}', [UserRoleController::class, 'destroy']); // hapus role
