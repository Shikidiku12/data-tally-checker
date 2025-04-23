<?php

namespace App\Http\Controllers;

use App\Models\ImsAggregatedStatistics;
use App\Models\ImsRoundHistory;
use App\Models\LogRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RawDataPull extends Controller
{
    public function __invoke(Request $request)
    {
        set_time_limit(120);

        $uuid = Str::uuid()->toString();

        Log::info('uuid', ['uuid' => $uuid]);

        Log::info('Triggering manual game history call');

        $filters = json_encode([
            'casino' => ["3811"],
            'daterange' => json_encode([
                // 'startdate' => $request->input('startDate'),
                // 'enddate' => $request->input('endDate'),
                'startdate' => "2025-01-01 00:00:00",
                'enddate' => "2025-01-01 00:01:00"
            ]),
            'sdin' => "2",
            'siaccounts' => "3",
            'currency' => ["MYR"],
        ]);

        Log::info('This is the filter', ['data' => json_decode($filters)]);

        $formData = [
            'reportId' => 'Reporting___Game_history',
            'configurationCode' => '258276',
            'format' => 'json',
            'apikey' => env('API_BOT_KEY'),
            'filters' => $filters,
            'outputs' => 'gamedate,gamecode,gamename,currencycode,bet,totalwins,username,progressiveshare,jackpotwin',
            'jsonOptions' => json_encode(["includeLegend" => "none"]),
        ];

        $ch = curl_init();

        Log::info('environement url', ['url' => env('API_BOT_URL')]);

        curl_setopt($ch, CURLOPT_URL, env('API_BOT_URL'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $formData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, [
        //     "Content-Type: multipart/form-data"
        // ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 180);

        $log = new LogRecord();
        $log->request_body = json_encode($formData);
        $log->meta_data = json_encode(curl_getinfo($ch));
        $log->endpoint = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        $log->platform = 'midway';
        $log->log_ticket = $uuid;
        $log->save();

        $response = curl_exec($ch);

        // Log::info('Showing response', ['response' => $response]);

        // return response()->json([],200);

        if (curl_errno($ch)) {
            Log::info('Error ecnountered');
            Log::info('Error: ', ['error' => $response]);
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Error occured during manual API call' . curl_errno($ch);
            $log->save();
        } else {
            Log::info('Successful API call', ['response' => $response]);
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Successful manual API call';
            $log->save();
        }

        curl_close($ch);

        $encodedResponse = json_decode($response);
        Log::info('Showing response', ['response' => $encodedResponse]);

        $responseData = $encodedResponse->data;

        foreach ($responseData as $item) {
            ImsAggregatedStatistics::create([
                'player_name' => $item->username ?? null,
                'ims_game_name' => $item->gamename ?? null,
                'round_code' => $item->gamecode ?? null,
                'bet' => $item->bet ?? null,
                'win' => $item->totalwins ?? null,
                'prog_bet' => $item->progressiveshare ?? null,
                'prog_win' => $item->jackpotwin ?? null,
                'completion_date' => $item->gamedate ?? null,
                'currency' => $item->currencycode ?? null,
            ]);
        }

        return response()->json(['yey' => 'yey'], 200)
            ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
            ->header('Access-Control-Allow-Credentials', 'true');
    }
}
