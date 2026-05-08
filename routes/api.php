<?php

use App\Http\Controllers\Api\ServerHubController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Server Hub API (public, no auth required)
Route::get('/servers', [ServerHubController::class, 'index']);
Route::post('/servers/advertise', [ServerHubController::class, 'advertise']);
Route::get('/servers/info', [ServerHubController::class, 'show']);
