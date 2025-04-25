<?php

namespace App\Http\Controllers;

use App\Models\ImsAggregatedGames;
use App\Models\ImsAggregatedStatistics;
use App\Models\LogRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ScheduleAggregatedGamesCall extends Controller
{
    protected $uuid;

    public function __construct($uuid)
    {
        $this->uuid = $uuid;
    }

    public function __invoke()
    {
        Log::info('Triggering scheduled game history call');

        $now = Carbon::now();
        $reference = $now->second(0);
        $startTime = $reference->copy()->addMinutes(-20);
        $endTime = $reference->copy()->addMinutes(-10);

        $filters = json_encode([
            'frgame' => "true",
            'sdin' => "2",
            'frozen' => "3",
            'casino' => ["3811"],
            'siaccounts' => "2",
            'daterange' => json_encode([
                // 'startdate' => "2025-03-23 00:00:00",
                // 'enddate' => "2025-03-23 00:05:00",
                'startdate' => $startTime,
                'enddate' => $endTime,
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

        $encodedResponse = json_decode($response);

        $responseData = $encodedResponse->data;

        foreach ($responseData as $item) {
            ImsAggregatedGames::create([
                'player_name' => $item->username ?? null,
                'ims_game_name' => $item->gamename ?? null,
                'round_code' => $item->gamecode ?? null,
                'bet' => $item->totalbets ?? null,
                'win' => $item->totalwins ?? null,
                'prog_bet' => $item->progressiveshare ?? null,
                'prog_win' => $item->jackpotwins ?? null,
                'game_date' => $item->gamedate ?? null,
                'currency' => $item->currencycode ?? null,
            ]);
        }
    }
}
