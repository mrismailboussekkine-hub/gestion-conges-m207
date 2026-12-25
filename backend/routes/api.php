<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DemandeController;
use App\Http\Controllers\Api\EmployeController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SoldeCongeController;
use App\Http\Controllers\Api\SoldeEmployeController;
use App\Http\Controllers\Api\StatistiqueController;
use App\Http\Controllers\Api\TypeCongeController;
use App\Http\Controllers\Api\TypeEmployeController;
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

    // RH
    Route::middleware('role:rh')->group(function () {
        Route::patch('/demandes/{id}/decision', [DemandeController::class, 'decision']);
        Route::get('/statistiques', [StatistiqueController::class, 'index']);
    });

    // Administrateur
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('employes', EmployeController::class)->except('show')->parameters(['employes' => 'cin']);
        Route::apiResource('services', ServiceController::class)->except('show')->parameters(['services' => 'id']);
        Route::apiResource('types-employes', TypeEmployeController::class)->except('show')->parameters(['types-employes' => 'id']);
        Route::apiResource('types-conges', TypeCongeController::class)->only(['store', 'update', 'destroy'])->parameters(['types-conges' => 'id']);
        Route::apiResource('soldes-employes', SoldeEmployeController::class)->only(['index', 'store', 'update'])->parameters(['soldes-employes' => 'id']);
    });
});
