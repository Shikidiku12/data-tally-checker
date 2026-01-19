<?php

namespace App\Http\Controllers;

use App\Models\ImsPlayerStats;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Services\ImsPlayerStatsCall;
use App\Http\Services\MwPlayerStatsCall;
use Illuminate\Support\Facades\DB;

class ScheduledDataComparison extends Controller
{
    // TODO: 
    //   1. [DONE - but not yet cached] In ImsPlayeStatsCall, make the storage of data to be cached for 7 days
    //   2. [DONE] In ImsPlayerStatsCall, include a logic that will compute the total of the retrieved data then store it permanently in a different table
    //      [DONE] 2.1. Need to include all of the fields described by DROR: House earnings
    //   3. [DONE] Prepare a MWGameStatsCall service that will call MW gamestats report filtered by daily and store it in cache

    //   4. Compare the house earnings and net gaming

    //   5. For steps 3 and 4, make this as mock for now where it will return a response based from the ImsPlayerStatsCall.
    //      -correct data
    //      -modify the data where some player bets are different
    //      -add matching game round both in IMS and MW

    //   6. Any players found mistmatch or no equivalent on the other will be stored in the player mismatch table
    //      -[
    //          {player:name,bet:{mw:1,ims:2},win:{mw:1,ims:2},jp_bet:{mw:1,ims:2},jp_win:{mw:1,ims:2},he_ng{mw:1,ims:2}},
    //          {player:name,bet:{mw:1},win:{mw:1},jp_bet:{mw:1},jp_win:{mw:1}}
    //       ]

    //  ########################## solution that will utilize only the player wallet transactoins
    //   7. Perform the comparison 
    //   CASE 1: IMS > MW
    //   For each player call the player wallet transactions [2 days] report and gameTransactionLineItemsReport
    //       -compare both records and find the discrepancy
    //   CASE 2: MW > IMS
    //   For each player call the player wallet transactions report and gameTransactionLineItemsReport
    //       -use the time in gameTransactionLineItemsReport as basis for the search in player wallet transactions

    // ######################### Solution that will use game history
    //   7. Iterate over all the mismatched players, 
    //      -for each player need to call the IMS 3 times since we need data for 3 datys (ilang araw ba before automatic close)
    //      -only get the data that has a start date of the current date
    //      -compare each round for discrepancy
    //      -[
    //          {round:123,trx:123,player:name,bet:{mw:1,ims:2},win:{mw:1,ims:2},jp_bet:{mw:1,ims:2},jp_win:{mw:1,ims:2}},
    //          {round:123,trx:123,player:name,bet:{mw:1},win:{mw:1},jp_bet:{mw:1},jp_win:{mw:1}
    //       ]
    //   8. Iterate over all the mismatched rounds,
    //      -for each round need to call MW gameTransactionLineItem report and player wallet transactions
    //      -filter player wallet transactions to match the data by transaction code

    public function __construct(
        protected ImsPlayerStatsCall $playerStatsData,
        protected MwPlayerStatsCall $gameStatsData
    ) {}


    public function compiler($array, $keys)
    {
        $compiled_array = [];

        foreach ($array as $item) {

            $array_key = [];

            foreach ($keys as $key) {
                $array_key[] = $item[$key];
            }

            $imploded_element = implode("_", $array_key);
            $compiled_array[] = $imploded_element;
        }

        return $compiled_array;
    }


    // TODO: Need to fix the data if it is passed as object, array, or json. 
    // Need ata na array kasi yung method ko ay for array.
    public function compareAndInvestigate($uuid)
    {
        // Calling the playerstatsdata where data is filtered by player name
        $imsAggStatsData = $this->playerStatsData->fetch($uuid);

        // Retrieving data in the DB to fetch aggregated playerstatsdata
        // $now = Carbon::now();
        // $startTime = $now->copy()->subDays(3)->format('Y-m-d');
        // $endTime = $now->copy()->subDays(2)->format('Y-m-d');

        // $selectRawString = "DATE(game_date) as date,currency,SUM(bet) as bet,SUM(win) as win,SUM(prog_bet) as prog_bet,SUM(prog_win) as prog_win";
        // $groupByColumns = [DB::raw('DATE(game_date)'),'currency'];

        // $AggregatedPlayerStatsData = ImsPlayerStats::AggregatedPlayerStatsData([
        //     'selectRawString' => $selectRawString,
        //     'startDate' => $startTime,
        //     'endDate' => $endTime,
        //     'groupByColumns' => $groupByColumns,
        // ]);

        // $AggregatedPlayerStatsData = AggregatedImsPlayerStats::whereBetween('game_date', [$startTime, $endTime])->get();
        // Log::info('This is the aggregated player stats', ['stats' => $AggregatedPlayerStatsData]);

        // Calling MW Daily report filtered by player
        $mwAggStatsData = $this->gameStatsData->fetch($uuid);

        // Comparison of the Aggregated
        $ims_compiled_data = $this->compiler($imsAggStatsData, ['currency', 'game_date', 'house_earning']);
        $mw_compiled_data = $this->compiler($mwAggStatsData, ['currency', 'game_date', 'net_gaming']);

        Log::info('IMS Compiled Data: ', $ims_compiled_data);
        Log::info('MW Compiled Data: ', $mw_compiled_data);

        $ims_excess = array_diff($ims_compiled_data, $mw_compiled_data);
        $mw_excess = array_diff($mw_compiled_data, $ims_compiled_data);

        Log::info('Excess IMS Data', $ims_excess);
        Log::info('Excess MW Data', $mw_excess);

        return response()->json([], 200);
    }
}
