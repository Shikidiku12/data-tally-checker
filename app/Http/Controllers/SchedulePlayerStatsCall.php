<?php

namespace App\Http\Controllers;

use App\Models\ImsPlayerStats;
use App\Models\LogRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SchedulePlayerStatsCall extends Controller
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
        $startTime = $now->copy()->subDays(3)->format('Y-m-d');
        $endTime = $now->copy()->subDays(2)->format('Y-m-d');

        $filters = [
            "hasdeposited" => "3",
            "hasbet" => "3",
            "frozen" => "3",
            "sdin" => "2",
            "casino" => ["3811"],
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
            'apikey' => 'AK-2-Dv7dryci5qBjqOr0eXLgF30DQ55-JBwWN9crxmc-LL',
            'filters' => json_encode($filters),
            'outputs' => 'currency,statsdate,username,bets,wins,progressiveshare,progressivewins',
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

        Log::info('Response: ', ['data' => $response]);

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

        // Log::info('Scheduler response: ', ['data' => $encodedResponse]);

        $responseData = $encodedResponse->data;        

        foreach ($responseData as $item) {
            ImsPlayerStats::create([
                'player_name' => $item->username ?? null,
                'bet' => $item->bets ?? null,
                'win' => $item->wins ?? null,
                'prog_bet' => $item->progressiveshare ?? null,
                'prog_win' => $item->progressivewins ?? null,
                'game_date' => $item->statsdate ?? null,
                'currency' => $item->currency ?? null,
            ]);
        }
    }
}
