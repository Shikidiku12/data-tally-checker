<?php

namespace App\Http\Controllers;

use App\Models\ImsRoundHistory;
use App\Models\LogRecord;
use App\Models\Record;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ScheduleGameHistoryCall extends Controller
{
    protected $uuid;

    public function __construct($uuid)
    {
        $this->uuid = $uuid;
    }

    public function __invoke()
    {
        ini_set('memory_limit', '256M');

        // Log::info('uuid', ['uuid' => $this->uuid]);

        // Log::info('Triggering scheduled game history call');

        $filters = json_encode([
            'casino' => ["3811"],
            'daterange' => json_encode([
                // 'startdate' => "2023-04-07 00:00:00",
                // 'enddate' => "2023-04-07 23:59:59",
                'startdate' => "2025-01-01 00:00:00",
                'enddate' => "2025-01-01 00:01:00",
            ]),
            'sdin' => "2",
            'siaccounts' => "3",
            'currency' => ["MYR"],
        ]);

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

        // Log::info('This is the filter', ['data' => json_decode($filters)]);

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

        // var_dump(($response));

        if (curl_errno($ch)) {
            Log::info('Error ecnountered');
            Log::info('Error: ', ['error' => $response]);
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Error occured during scheduled API call';
            $log->save();
        } else {
            Log::info('Successful API call', ['response' => $response]);
            // $log->response_body = $response;
            $log->status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $log->log_message = 'Successful scheduled API call';
            $log->save();
        }

        curl_close($ch);

        $encodedResponse = json_decode($response);
        // Log::info('Showing response', ['response' => $encodedResponse]);

        $responseData = $encodedResponse->data;

        foreach ($responseData as $item) {
            ImsRoundHistory::create([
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
    }
}
