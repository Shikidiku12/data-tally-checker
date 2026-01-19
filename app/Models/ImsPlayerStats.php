<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ImsPlayerStats extends Model
{
    use HasFactory;

    protected $table = 'ims_player_stats';

    protected $fillable = [
        'player_name',
        'bet',
        'win',
        'prog_bet',
        'prog_win',
        'game_date',
        'currency',
        'house_earning',
    ];

    public static function AggregatedPlayerStatsData(array $params)
    {
        $selectRawString = array_key_exists('selectRawString', $params) == true ? $params['selectRawString'] : null;
        $playerInput = array_key_exists('playerInput', $params) == true ?  $params['playerInput'] : null;
        $groupByColumns = array_key_exists('groupByColumns', $params) == true ? $params['groupByColumns'] : [];
        $startDate = array_key_exists('startDate', $params) == true ? $params['startDate'] : null;
        $endDate = array_key_exists('endDate', $params) == true ? $params['endDate'] : null;

        Log::info('These are the params', ['params' => $params]);
        Log::info('This is the raw string', ['string' => $selectRawString]);
        Log::info('The group column', ['column' => $groupByColumns]);

        return self::selectRaw($selectRawString)
            ->when($playerInput !== null, function ($query) use ($playerInput) {
                return $query->where('player_name', $playerInput);
            })
            ->when(!empty($groupByColumns), function ($query) use ($groupByColumns) {
                return $query->groupBy(...$groupByColumns);
            })
            ->whereBetween('game_date', [$startDate, $endDate])
            ->get();
    }
}
