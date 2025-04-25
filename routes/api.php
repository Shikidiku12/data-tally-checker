<?php

use App\Http\Controllers\ImsAggregatedGamesData;
use App\Http\Controllers\ImsAggregatedGamesRawDataPull;
use App\Http\Controllers\ImsPlayerStatsData;
use App\Http\Controllers\ImsPlayerStatsMidwayData;
use App\Http\Controllers\ImsPlayerStatsRawDataPull;
use App\Http\Controllers\LogRecord;
use App\Http\Controllers\RawDataPull;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/data-tally/midway/aggregated-games', ImsAggregatedGamesData::class);
Route::get('/data-tally/midway/playerstats', ImsPlayerStatsData::class);
Route::get('/quick-data-test', ImsAggregatedGamesData::class);

Route::get('/log-record', LogRecord::class);
Route::get('/raw-data/aggregated-games', ImsAggregatedGamesRawDataPull::class);
Route::get('/raw-data/playerstats', ImsPlayerStatsRawDataPull::class);

Route::get('/test', function (Request $request) {
    return response()->json(['message' => 'API is working'], 200);
});