<?php

use App\Http\Controllers\Api\MesinController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('mesin', MesinController::class);
});