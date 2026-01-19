<?php

namespace App\Http\Controllers;

use App\Models\ImsPlayerStats;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImsPlayerStatsData extends Controller
{
    public function __invoke(Request $request)
    {
        // Setting up of query params to fetch data in the playerstats database
        $playerInput = $request->filled('player') ? $request->input('player') : false;
        $filterColumn = $request->input('filterColumn');

        $firstDay = Carbon::today()->startOfMonth()->toDateString();
        $currentDay = Carbon::now();

        if (!$filterColumn) {
            return response()->json(["error" => 'Fill up the filter column field'], 400);
        }

        $filterColumnArray = explode(',', $filterColumn);

        $dailyColumn = in_array('daily', $filterColumnArray) ? DB::raw('DATE(game_date)') : null;
        $playerColumn = in_array('player', $filterColumnArray) ? 'player_name' : null;

        $selectColumns = [];
        if (in_array('daily', $filterColumnArray)) $selectColumns[] = 'DATE(game_date) as day';
        if (in_array('player', $filterColumnArray)) $selectColumns[] = 'player_name';
        if (in_array('game', $filterColumnArray)) $selectColumns[] = 'ims_game_name';

        $groupByColumns = array_filter([$dailyColumn, $playerColumn]);
        $groupByColumns[] = 'currency';

        $selectRawString = implode(', ', $selectColumns) . ",
            currency,
            SUM(bet) as bet,
            SUM(win) as win,
            SUM(prog_bet) as prog_bet,
            SUM(prog_win) as prog_win
        ";

        // Fetch data in DB
        $data = ImsPlayerStats::selectRaw($selectRawString)
            ->when($playerInput !== false, function ($query) use ($playerInput) {
                return $query->where('player_name', $playerInput);
            })
            ->when(!empty($groupByColumns), function ($query) use ($groupByColumns) {
                return $query->groupBy(...$groupByColumns);
            })
            ->whereBetween('game_date', [$firstDay, $currentDay])
            ->get();

        return response()->json($data, 200);
    }
}
