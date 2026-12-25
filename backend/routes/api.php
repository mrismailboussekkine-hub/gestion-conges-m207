<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DemandeController;
use App\Http\Controllers\Api\SoldeCongeController;
use App\Http\Controllers\Api\TypeCongeController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/types-conges', [TypeCongeController::class, 'index']);
    Route::get('/soldes-conges', [SoldeCongeController::class, 'index']);

    Route::get('/demandes', [DemandeController::class, 'index']);
    Route::post('/demandes', [DemandeController::class, 'store']);
    Route::get('/demandes/{id}', [DemandeController::class, 'show']);
    Route::put('/demandes/{id}', [DemandeController::class, 'update']);
    Route::delete('/demandes/{id}', [DemandeController::class, 'destroy']);
    Route::get('/demandes/{id}/justificatif', [DemandeController::class, 'justificatif']);
    Route::patch('/demandes/{id}/decision', [DemandeController::class, 'decision'])->middleware('role:rh');
});
