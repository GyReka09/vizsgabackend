<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/events', [EventController::class, 'index']);
Route::put('/events/{id}/{p}', [EventController::class, 'edit']);
Route::delete('/events/{id}', [EventController::class, 'destroy']);
route::get('/events/{id}', [EventController::class, 'show']);
