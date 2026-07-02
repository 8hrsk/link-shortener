<?php

use App\Http\Controllers\Api\V1\LinkApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 Routes
|--------------------------------------------------------------------------
|
| All routes require authentication via Sanctum (session or token).
| Endpoints are prefixed with /api/v1 by the RouteServiceProvider.
|
*/

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('link', LinkApiController::class);
});
