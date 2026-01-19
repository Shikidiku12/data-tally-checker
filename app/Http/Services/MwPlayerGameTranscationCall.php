<?php

namespace App\Http\Services;

use App\Models\LogRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MwPlayerGameTranscationCall

{
    protected $uuid;

    // public function __construct($uuid)
    // {
    //     $this->uuid = $uuid;
    // }

    public function fetch($uuid)
    {
        Log::info('Triggering MW player game transactions API call');

        $now = Carbon::now();
        // $startTime = $now->copy()->subDays(3)->format('Y-m-d h:m:s');
        // $endTime = $now->copy()->subDays(2)->format('Y-m-d h:m:s');

        $startTime = '2025-05-16 00:00:00';
        $endTime = '2025-05-16 23:59:00';

        $response = Http::withOptions([
            'verify' => false,
            'allow_redirects' => true
        ])->withHeaders([
            'x-auth-admin-key' => env('MW_ADMIN_KEY'),
        ])->get(
            env('MW_URL') . env('MW_API_TRANSACTIONS_ENDPOINT'),
            [
                'timezone' => env('MW_API_TIMEZONE'),
                'game_server' => env('MW_API_SERVER'),
                'bet_start_date' => $startTime,
                'bet_end_date' => $endTime,
            ]
        );

        Log::info('Response', ['response' => $response]);

        return response()->json($response, 200);

        // if (curl_errno($ch)) {
        //     Log::info('Error ecnountered');
        //     Log::info('Error: ', ['error' => $response]);
        //     $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        //     $log->log_message = 'Error occured during scheduled API call';
        //     $log->save();
        // } else {
        //     Log::info('Successful API call');
        //     $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        //     $log->log_message = 'Successful scheduled API call';
        //     $log->save();
        // }

        // Log::info('This is the response', ['data'=>$response]);

        // $encodedResponse = json_decode($response);

        // $responseData = $encodedResponse->data;

        // foreach ($responseData as $item) {
        //     // Sum of daily player stats
        //     $groupKey = $item->statsdate . ':' . $item->currency;

        //     if (!isset($result[$groupKey])) {
        //         $result[$groupKey] = [
        //             'game_date' => $item->statsdate,
        //             'currency' => $item->currency,
        //             'bet' => 0,
        //             'win' => 0,
        //             'prog_bet' => 0,
        //             'prog_win' => 0,
        //             'house_earning' => 0,
        //         ];
        //     }

        //     $result[$groupKey]['bet'] += $item->bets;
        //     $result[$groupKey]['win'] += $item->wins;
        //     $result[$groupKey]['prog_bet'] += $item->progressiveshare;
        //     $result[$groupKey]['prog_win'] += $item->progressivewins;
        //     $result[$groupKey]['house_earning'] += $item->houseearnings;

        //     Storing IMS Player Stats Data in DB
        //     ImsPlayerStats::create([
        //         'player_name' => $item->username ?? null,
        //         'bet' => $item->bets ?? null,
        //         'win' => $item->wins ?? null,
        //         'prog_bet' => $item->progressiveshare ?? null,
        //         'prog_win' => $item->progressivewins ?? null,
        //         'game_date' => $item->statsdate ?? null,
        //         'currency' => $item->currency ?? null,
        //         'house_earning' => $item->houseearnings ?? null,
        //     ]);
        // }

        // $aggregatedImsPlayerStats = array_values($result);
        // Log::info('aggregatedImsPlayerStats', $aggregatedImsPlayerStats);

        // AggregatedImsPlayerStats::insert($aggregatedImsPlayerStats);
    }
}
