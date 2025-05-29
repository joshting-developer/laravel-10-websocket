<?php

use App\Events\GlobalEvent;
use App\Events\PrivateTestEvent;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::withoutMiddleware('auth:api')->group(function () {
    Route::get('/send-private-message', function () {
        broadcast(new PrivateTestEvent('Hello from private!'));

        return response()->json(['status' => 'ok']);
    });
    
    Route::get('/send-global-message', function () {
        broadcast(new GlobalEvent('Hello from global!'));

        return response()->json(['status' => 'ok']);
    });
});
