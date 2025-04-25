<?php

namespace App\Http\Controllers;

use App\Models\ImsAggregatedGames;
use App\Models\LogRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImsAggregatedGamesRawDataPull extends Controller
{
    public function __invoke(Request $request)
    {
        set_time_limit(120);

        $uuid = Str::uuid()->toString();

        Log::info('uuid', ['uuid' => $uuid]);

        Log::info('Triggering manual game history call');

        // Game History API Call
        // $filters = json_encode([
        //     'casino' => ["3811"],
        //     'daterange' => json_encode([
        //         'startdate' => $request->input('startDate'),
        //         'enddate' => $request->input('endDate'),
        //         // 'startdate' => "2025-01-01 00:00:00",
        //         // 'enddate' => "2025-01-01 00:01:00"
        //     ]),
        //     'sdin' => "2",
        //     'siaccounts' => "3",
        //     'currency' => ["MYR"],
        // ]);

        // $formData = [
        //     'reportId' => 'Reporting___Game_history',
        //     'configurationCode' => '258276',
        //     'format' => 'json',
        //     'apikey' => env('API_BOT_KEY'),
        //     'filters' => $filters,
        //     'outputs' => 'gamedate,gamecode,gamename,currencycode,bet,totalwins,username,progressiveshare,jackpotwin',
        //     'jsonOptions' => json_encode(["includeLegend" => "none"]),
        // ];

        // ###################

        // Aggregated game stats
        $filters = json_encode([
            'frgame' => "true",
            'sdin' => "2",
            'frozen' => "3",
            'casino' => ["3811"],
            'siaccounts' => "2",
            'daterange' => json_encode([
                'startdate' => $request->input('startDate'),
                'enddate' => $request->input('endDate'),
            ]),
            'time_zone_picker' => "Asia/Kuala_Lumpur",
            'reportBy' => "playercode,game,gamehour,sessionid",
        ]);

        $formData = [
            'reportId' => 'Reporting___Aggregated_games',
            'configurationCode' => '258701',
            'format' => 'json',
            'apikey' => 'AK-2-Dv7dryci5qBjqOr0eXLgF30DQ55-JBwWN9crxmc-LL',
            'filters' => $filters,
            'outputs' => 'currencycode,gamehour,playercode,username,gamename,totalbets,totalwins,progressiveshare,jackpotwins',
            'jsonOptions' => json_encode(["includeLegend" => "none"]),
        ];

        // ##########################

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, env('API_BOT_URL'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $formData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 180);

        $log = new LogRecord();
        $log->request_body = json_encode($formData);
        $log->meta_data = json_encode(curl_getinfo($ch));
        $log->endpoint = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        $log->platform = 'midway';
        $log->log_ticket = $uuid;
        $log->save();

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            Log::info('Error ecnountered');
            Log::info('Error: ', ['error' => $response]);
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Error occured during manual API call' . curl_errno($ch);
            $log->save();
        } else {
            Log::info('Successful API call');
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Successful manual API call';
            $log->save();
        }

        curl_close($ch);

        $encodedResponse = json_decode($response);

        $responseData = $encodedResponse->data;

        $chunkedData = [];
        $chunkedDataElement = [];
        $chunkedDataCounter = 0;

        foreach ($responseData as $item) {
            if ($chunkedDataCounter !== 1000) {
                $chunkedDataElement[] = [
                    'player_name' => $item->username ?? null,
                    'ims_game_name' => $item->gamename ?? null,
                    'bet' => $item->totalbets ?? null,
                    'win' => $item->totalwins ?? null,
                    'prog_bet' => $item->progressiveshare ?? null,
                    'prog_win' => $item->jackpotwins ?? null,
                    'game_date' => Carbon::parse($item->gamehour)->format('Y-m-d H:i:s') ?? null,
                    'currency' => $item->currencycode ?? null,
                ];
                $chunkedDataCounter++;
            } else {
                $chunkedData[] = $chunkedDataElement;
                $chunkedDataElement = [];
                $chunkedDataCounter = 0;
            }
        }

        foreach ($chunkedData as $data) {
            ImsAggregatedGames::insert($data);
        }

        return response()->json($responseData, 200)
            ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
            ->header('Access-Control-Allow-Credentials', 'true');
    }
}
