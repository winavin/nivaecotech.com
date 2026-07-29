<?php

use App\Http\Controllers\Api\PositionApiController;
use App\Http\Controllers\Api\RoleApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web'])->name('api.')->group(function () {
    Route::apiResource('roles', RoleApiController::class);
    Route::post('roles/{role}/assign', [RoleApiController::class, 'assignUser'])->name('roles.assign');
    Route::post('roles/{role}/detach', [RoleApiController::class, 'detachUser'])->name('roles.detach');

    Route::apiResource('positions', PositionApiController::class);
    Route::post('positions/{position}/assign', [PositionApiController::class, 'assignUser'])->name('positions.assign');
    Route::post('positions/{position}/detach', [PositionApiController::class, 'detachUser'])->name('positions.detach');
});
