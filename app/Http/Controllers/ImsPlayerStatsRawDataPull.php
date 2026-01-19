<?php

namespace App\Http\Controllers;

use App\Models\ImsPlayerStats;
use App\Models\LogRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImsPlayerStatsRawDataPull extends Controller
{
    public function __invoke(Request $request)
    {
        set_time_limit(120);

        $uuid = Str::uuid()->toString();

        Log::info('uuid', ['uuid' => $uuid]);

        Log::info('Triggering manual game history call');

        $filters = [
            "hasdeposited" => "3",
            "hasbet" => "3",
            "frozen" => "3",
            "sdin" => "2",
            "casino" => ["3811"],
            "siaccounts" => "2",
            "daterange" => [
                "startdate" => $request->input('startDate'),
                "enddate" => $request->input('endDate'),
            ],
            "reportBy" => "date1,username",
        ];
        
        $formData = [
            'reportId' => 'Reporting___Player_statistics',
            'configurationCode' => '259889',
            'format' => 'json',
            'apikey' => 'AK-2-Dv7dryci5qBjqOr0eXLgF30DQ55-JBwWN9crxmc-LL',
            'filters' => json_encode($filters),
            'outputs' => 'currency,statsdate,username,bets,wins,progressiveshare,progressivewins',
            'jsonOptions' => json_encode(["includeLegend" => "none"]),
        ];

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
                    'bet' => $item->bets ?? null,
                    'win' => $item->wins ?? null,
                    'prog_bet' => $item->progressiveshare ?? null,
                    'prog_win' => $item->progressivewins ?? null,
                    'game_date' => $item->statsdate ?? null,
                    'currency' => $item->currency ?? null,
                ];
                $chunkedDataCounter++;
            } else {
                $chunkedData[] = $chunkedDataElement;
                $chunkedDataElement = [];
                $chunkedDataCounter = 0;
            }
        }

        foreach ($chunkedData as $data) {
            ImsPlayerStats::insert($data);
        }

        return response()->json($responseData, 200)
            ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
            ->header('Access-Control-Allow-Credentials', 'true');
    }
}
