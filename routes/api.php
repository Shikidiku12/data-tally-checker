<?php

use App\Http\Controllers\ImsGameHistoryData;
use App\Http\Controllers\LogRecord;
use App\Http\Controllers\RawDataPull;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/game-history/midway', ImsGameHistoryData::class);
Route::get('/quick-data-test', ImsGameHistoryData::class);

Route::get('/log-record', LogRecord::class);
Route::get('/raw-data', RawDataPull::class);

Route::get('/test', function (Request $request) {
    return response()->json(['message' => 'API is working'], 200);
});