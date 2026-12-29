<?php

use App\Http\Controllers\Api\MapApiController;
use Illuminate\Support\Facades\Route;

Route::get('/map/boards', [MapApiController::class, 'mapBoards'])->name('api.map.boards');
Route::get('/boards/{board}/availability', [MapApiController::class, 'checkAvailability'])->name('api.boards.availability');
Route::get('/locations/districts', [MapApiController::class, 'districts'])->name('api.locations.districts');
