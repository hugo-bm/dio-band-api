<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BandController;
use App\Http\Controllers\Api\SongController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    Route::apiResource('bands', BandController::class);
    Route::apiResource('songs', SongController::class);
    /**
     * Routes for test only
     */
    if (app()->environment('testing')) {
        Route::get('/forbidden-test', fn() => abort(403, 'Forbidden test'));
        Route::get('/error-test', fn() => throw new \Exception('Test error'));
    }
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
