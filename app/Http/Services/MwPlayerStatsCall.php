<?php

namespace App\Http\Services;

use App\Models\AggregatedMwPlayerStats;
use App\Models\LogRecord;
use App\Models\MwPlayerStats;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MwPlayerStatsCall

{
    protected $uuid;

    // public function __construct($uuid)
    // {
    //     $this->uuid = $uuid;
    // }

    // TODO:
    //   1. Need to total all the entities under the query and check all of the pages. Then store in the DB
    //   2. Need to migrate the tables

    // NOTE: Since hindi ko naman makuha ng isang bagsakan yung data, then might as well pull daily reports by player, store the data, aggregate it, then store the data.

    public function fetch($uuid)
    {
        Log::info('Triggering MW Daily Reports API call');

        $now = Carbon::now();
        // $startTime = $now->copy()->subDays(3)->format('Y-m-d');
        // $endTime = $now->copy()->subDays(2)->format('Y-m-d');

        $startTime = '2025-05-16';
        $endTime = '2025-05-16';

        $currentPage = 0;
        $lastPage = 1;

        $midwayResponse = [];

        if ($currentPage != $lastPage) {
            $response = $this->triggerMwPlayerStatsAPI($startTime, $endTime, ($currentPage + 1), 1000);
            $currentPage += 1;
            $lastPage = $response['pagination']['last_page'];
            $midwayResponse = array_merge($midwayResponse, $response['data']);
        }

        Log::info('Response from midway player stats', ['response' => $midwayResponse]);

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

        foreach ($midwayResponse as $item) {
            // Sum of daily entity stats
            // Needs to be modified once the update on daily report was done by midway team
            $groupKey = $item['date'] . ':' . $item['currency'];

            Log::info('Item',['item'=>$item]);

            if (!isset($result[$groupKey])) {
                $result[$groupKey] = [
                    'game_date' => $item['date'],
                    'currency' => $item['currency'],
                    'player_count' => 0,
                    'game_count' => 0,
                    'bet' => 0,
                    'win' => 0,
                    'refund' => 0,
                    'prog_bet' => 0,
                    'prog_win' => 0,
                    'free_spin_bet' => 0,
                    'free_spin_win' => 0,
                    'golden_chip_bet' => 0,
                    'golden_chip_win' => 0,
                    'net_gaming' => 0,
                ];
            }

            $result[$groupKey]['player_count'] += $item['player_count'];
            $result[$groupKey]['game_count'] += $item['game_count'];
            $result[$groupKey]['bet'] += $item['total_bets'];
            $result[$groupKey]['win'] += $item['total_wins'];
            $result[$groupKey]['refund'] += $item['total_refunds'];
            $result[$groupKey]['prog_bet'] += $item['total_progressive_share'];
            $result[$groupKey]['prog_win'] += $item['total_progressive_win'];
            $result[$groupKey]['free_spin_bet'] += $item['total_free_spin_bets'];
            $result[$groupKey]['free_spin_win'] += $item['total_free_spin_wins'];
            $result[$groupKey]['golden_chip_bet'] += $item['total_golden_chip_bets'];
            $result[$groupKey]['golden_chip_win'] += $item['total_golden_chip_wins'];
            // bet - refund - win - progressive bet - progressive win
            $result[$groupKey]['net_gaming'] +=
                ($item['total_bets'] - $item['total_refunds'] - $item['total_progressive_share'])
                - ($item['total_wins'] - $item['total_progressive_win']);

            MwPlayerStats::create([
                'currency' => $item['currency'] ?? null,
                'player_count' => $item['player_count'] ?? null,
                'game_count' => $item['game_count'] ?? null,
                'net_gaming' => ($item['total_bets'] - $item['total_refunds'] - $item['total_progressive_share'])
                    - ($item['total_wins'] - $item['total_progressive_win']) ?? null,
                'bet' => $item['total_bets'] ?? null,
                'win' => $item['total_wins'] ?? null,
                'refund' => $item['total_refunds'] ?? null,
                'free_spin_bet' => $item['total_free_spin_bets'] ?? null,
                'free_spin_win' => $item['total_free_spin_wins'] ?? null,
                'golden_chip_bet' => $item['total_golden_chip_bets'] ?? null,
                'golden_chip_win' => $item['total_golden_chip_wins'] ?? null,
                'prog_bet' => $item['total_progressive_share'] ?? null,
                'prog_win' => $item['total_progressive_win'] ?? null,
                'game_date' => $item['date'] ?? null,
            ]);
        }

        $aggregatedMwPlayerStats = array_values($result);
        Log::info('aggregatedMwPlayerStats', $aggregatedMwPlayerStats);

        AggregatedMwPlayerStats::insert($aggregatedMwPlayerStats);

        return $aggregatedMwPlayerStats;
    }

    private function triggerMwPlayerStatsAPI($startTime, $endTime, $page, $per_page)
    {
        return Http::withOptions([
            'verify' => false,
            'allow_redirects' => true
        ])->withHeaders([
            'x-auth-admin-key' => env('MW_ADMIN_KEY'),
        ])->get(
            env('MW_URL') . '/dailyReport',
            [
                'timezone' => env('MW_API_TIMEZONE'),
                'per_page' => $per_page,
                'page' => $page,
                'from_date' => $startTime,
                'to_date' => $endTime,
            ]
        );
    }
}
