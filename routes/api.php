<?php

use App\Http\Controllers\Api\KosApiController;
use Illuminate\Support\Facades\Route;

Route::get('/kosts', [KosApiController::class, 'indexKosts']);
Route::get('/kosts/{id}', [KosApiController::class, 'showKost']);
Route::post('/kosts', [KosApiController::class, 'storeKost']);
Route::put('/kosts/{id}', [KosApiController::class, 'updateKost']);
Route::delete('/kosts/{id}', [KosApiController::class, 'destroyKost']);

Route::get('/rooms', [KosApiController::class, 'indexRooms']);
Route::post('/rooms', [KosApiController::class, 'storeRoom']);