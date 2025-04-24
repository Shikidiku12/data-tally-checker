<?php

namespace App\Http\Controllers;

use App\Models\ImsAggregatedStatistics;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImsGameHistoryData extends Controller
{
    public function __invoke(Request $request)
    {
        $playerInput = $request->filled('player') ? $request->input('player') : false;
        $gameInput = $request->filled('game') ? $request->input('game') : false;
        $filterColumn = $request->input('filterColumn');

        $firstDay = Carbon::today()->startOfMonth()->toDateString();
        $currentDay = Carbon::now();

        if (!$filterColumn) {
            return response()->json(["error" => 'Fill up the filter column field'], 400);
        }

        $filterColumnArray = explode(',', $filterColumn);

        $dailyColumn = in_array('daily', $filterColumnArray) ? DB::raw('DATE(game_date)') : null;
        $playerColumn = in_array('player', $filterColumnArray) ? 'player_name' : null;
        $gameColumn = in_array('game', $filterColumnArray) ? 'ims_game_name' : null;

        $selectColumns = [];
        if (in_array('daily', $filterColumnArray)) $selectColumns[] = 'DATE(game_date) as day';
        if (in_array('player', $filterColumnArray)) $selectColumns[] = 'player_name';
        if (in_array('game', $filterColumnArray)) $selectColumns[] = 'ims_game_name';

        $groupByColumns = array_filter([$dailyColumn, $playerColumn, $gameColumn]);
        $groupByColumns[] = 'currency';

        $selectRawString = implode(', ', $selectColumns) . ",
            currency,
            SUM(bet) as bet,
            SUM(win) as win,
            SUM(prog_bet) as prog_bet,
            SUM(prog_win) as prog_win
        ";

        $data = ImsAggregatedStatistics::selectRaw($selectRawString)
            ->when($playerInput !== false, function ($query) use ($playerInput) {
                return $query->where('player_name', $playerInput);
            })
            ->when($gameInput !== false, function ($query) use ($gameInput) {
                return $query->where('ims_game_name', $gameInput);
            })
            ->when(!empty($groupByColumns), function ($query) use ($groupByColumns) {
                return $query->groupBy(...$groupByColumns);
            })
            ->whereBetween('game_date', [$firstDay, $currentDay])
            ->get();

        return response()->json($data, 200);
    }
}
