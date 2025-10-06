<?php

use Illuminate\Support\Facades\Route;

// Importa controladores completos (ajusta si los tienes en otro namespace)
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BusinessController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\AgendaController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\CustomizationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí defines las rutas para tu API. Laravel aplicará el prefijo /api
| de forma automática (gracias a RouteServiceProvider).
|
*/

Route::prefix('v1')->group(function () {
    Route::apiResource('statuses', StatusController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('plans', PlanController::class);
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('businesses', BusinessController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('services', ServiceController::class);
    Route::apiResource('agendas', AgendaController::class);
    Route::apiResource('appointments', AppointmentController::class);
    Route::apiResource('customizations', CustomizationController::class);
});
