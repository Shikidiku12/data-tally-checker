<?php

namespace App\Http\Services;

use App\Models\AggregatedImsPlayerStats;
use App\Models\ImsPlayerStats;
use App\Models\LogRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class ImsPlayerStatsCall

{
    protected $uuid;

    // public function __construct($uuid)
    // {
    //     $this->uuid = $uuid;
    // }

    public function fetch($uuid)
    {
        Log::info('Triggering IMS Player Statistics call');

        $now = Carbon::now();
        $startTime = $now->copy()->subDays(3)->format('Y-m-d');
        $endTime = $now->copy()->subDays(2)->format('Y-m-d');

        $filters = [
            "hasdeposited" => "3",
            "hasbet" => "3",
            "frozen" => "3",
            "sdin" => "2",
            "casino" => [env('API_BOT_CASINO')],
            "siaccounts" => "2",
            "daterange" => [
                "startdate" => $startTime,
                "enddate" => $endTime,
            ],
            "reportBy" => "date1,username",
        ];

        $formData = [
            'reportId' => 'Reporting___Player_statistics',
            'configurationCode' => '259889',
            'format' => 'json',
            'apikey' => env('API_BOT_KEY'),
            'filters' => json_encode($filters),
            'outputs' => 'currency,statsdate,username,bets,wins,progressiveshare,progressivewins,houseearnings',
            'jsonOptions' => json_encode(["includeLegend" => "none"]),
        ];

        Log::info('This is the filter: ', ['filters' => $filters]);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, env('API_BOT_URL'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $formData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: multipart/form-data"
        ]);

        $log = new LogRecord();
        $log->request_body = json_encode($formData);
        $log->meta_data = json_encode(curl_getinfo($ch));
        $log->endpoint = env('API_BOT_URL');
        $log->platform = 'midway';
        $log->log_ticket = $this->uuid;
        $log->save();

        $response = curl_exec($ch);

        // Log::info('Response: ', ['data' => $response]);

        if (curl_errno($ch)) {
            Log::info('Error ecnountered');
            Log::info('Error: ', ['error' => $response]);
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Error occured during scheduled API call';
            $log->save();
        } else {
            Log::info('Successful API call');
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Successful scheduled API call';
            $log->save();
        }

        curl_close($ch);

        // Log::info('This is the response', ['data'=>$response]);

        $encodedResponse = json_decode($response);

        $responseData = $encodedResponse->data;
        // $responseData = $encodedResponse['data'];

        foreach ($responseData as $item) {
            // Sum of daily player stats
            $groupKey = $item->statsdate . ':' . $item->currency;

            if (!isset($result[$groupKey])) {
                $result[$groupKey] = [
                    'game_date' => $item->statsdate,
                    'currency' => $item->currency,
                    'bet' => 0,
                    'win' => 0,
                    'prog_bet' => 0,
                    'prog_win' => 0,
                    'house_earning' => 0,
                ];
            }

            $result[$groupKey]['bet'] += $item->bets;
            $result[$groupKey]['win'] += $item->wins;
            $result[$groupKey]['prog_bet'] += $item->progressiveshare;
            $result[$groupKey]['prog_win'] += $item->progressivewins;
            $result[$groupKey]['house_earning'] += $item->houseearnings;

            // Storing IMS Player Stats Data in DB
            ImsPlayerStats::create([
                'player_name' => $item->username ?? null,
                'bet' => $item->bets ?? null,
                'win' => $item->wins ?? null,
                'prog_bet' => $item->progressiveshare ?? null,
                'prog_win' => $item->progressivewins ?? null,
                'game_date' => $item->statsdate ?? null,
                'currency' => $item->currency ?? null,
                'house_earning' => $item->houseearnings ?? null,
            ]);
        }

        $aggregatedImsPlayerStats = array_values($result);
        Log::info('aggregatedImsPlayerStats', $aggregatedImsPlayerStats);

        AggregatedImsPlayerStats::insert($aggregatedImsPlayerStats);

        return $aggregatedImsPlayerStats;
    }
}
