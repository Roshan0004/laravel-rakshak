<?php

use App\Http\Controllers\Api\V1\ActionController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\DesignationController;
use App\Http\Controllers\Api\V1\ModuleController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Tests\PermissionAssignmentController;
use App\Http\Controllers\Tests\RoleAssignmentController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::apiResource('actions', ActionController::class)->only(['index', 'show']);
    Route::apiResource('modules', ModuleController::class)->only(['index', 'show'])->middleware(['role:Admin']);
    Route::apiResource('roles', RoleController::class)->only(['index', 'show']);
    Route::apiResource('designations', DesignationController::class)->only(['index', 'show']);
    Route::apiResource('users', UserController::class)->only(['index', 'show']);

    Route::controller(RoleAssignmentController::class)->prefix('role-assignments')->group(function () {
        Route::post('/', 'store');
    });

    Route::controller(PermissionAssignmentController::class)->prefix('permission-assignments')->group(function () {
        Route::post('/', 'store');
    });
});
