<?php

use App\Http\Controllers\ScheduleAggregatedGamesCall;
use App\Http\Controllers\SchedulePlayerStatsCall;
use App\Models\LogRecord;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;


$uuid = null;

// Schedule::call(function () use (&$uuid) {
//     $uuid = Str::uuid()->toString();
//     Log::info('uuid', ['uuid' => $uuid]);
//     (new ScheduleAggregatedGamesCall($uuid))();
// })
//     ->everyTenMinutes()
//     ->onFailure(function () use (&$uuid) {
//         if (!$uuid) {
//             $uuid = Str::uuid()->toString();
//         }

//         $log = new LogRecord();
//         $log->endpoint = env('API_BOT_URL');
//         $log->log_message = 'Internal error occurred during the scheduled work';
//         $log->platform = 'midway';
//         $log->log_ticket = $uuid;
//         $log->save();

//         Log::error('Scheduled task failed!', ['uuid' => $uuid]);
//     });

Schedule::call(function () use (&$uuid) {
    $uuid = Str::uuid()->toString();
    Log::info('uuid', ['uuid' => $uuid]);
    (new SchedulePlayerStatsCall($uuid))();
})
    ->daily()
    // ->everyTwoMinutes()
    ->onFailure(function () use (&$uuid) {
        if (!$uuid) {
            $uuid = Str::uuid()->toString();
        }

        $log = new LogRecord();
        $log->endpoint = env('API_BOT_URL');
        $log->log_message = 'Internal error occurred during the scheduled work';
        $log->platform = 'midway';
        $log->log_ticket = $uuid;
        $log->save();

        Log::error('Scheduled task failed!', ['uuid' => $uuid]);
    });

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
