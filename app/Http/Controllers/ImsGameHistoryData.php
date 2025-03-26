<?php

namespace App\Http\Controllers;

use App\Models\ImsRoundHistory;
// use Illuminate\Container\Attributes\DB;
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

        Log::info('These are the parameters: ', [
            'playerInput' => $playerInput,
            'gameInput' => $gameInput,
            'filterColumn' => $filterColumn
        ]);

        if (!$filterColumn) {
            return response()->json(["error" => 'Fill up the filter column field'], 400);
        }

        $filterColumnArray = explode(',', $filterColumn);

        $dailyColumn = in_array('daily', $filterColumnArray) ? DB::raw('DATE(completion_date)') : null;
        $playerColumn = in_array('player', $filterColumnArray) ? 'player_name' : null;
        $gameColumn = in_array('game', $filterColumnArray) ? 'ims_game_name' : null;

        $selectColumns = [];
        if (in_array('daily', $filterColumnArray)) $selectColumns[] = 'DATE(completion_date) as day';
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

        Log::info('These are groupdata:',['group data'=>$groupByColumns]);
        Log::info('These are select columnds:',['group data'=>$selectColumns]);

        $data = ImsRoundHistory::selectRaw($selectRawString)
            ->when($playerInput !== false, function ($query) use ($playerInput) {
                return $query->where('player_name', $playerInput);
            })
            ->when($gameInput !== false, function ($query) use ($gameInput) {
                return $query->where('ims_game_name', $gameInput);
            })
            ->when(!empty($groupByColumns), function ($query) use ($groupByColumns) {
                return $query->groupBy(...$groupByColumns);
            })
            ->get();

        Log::info('These are the data:',['data'=>$data]);

        return response()->json($data, 200);
    }
}
