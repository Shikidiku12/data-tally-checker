<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AggregatedImsPlayerStats extends Model
{
    use HasFactory;

    protected $table = 'aggregated_ims_player_stats';

    protected $fillable = [
        'bet',
        'win',
        'prog_bet',
        'prog_win',
        'game_date',
        'currency',
    ];
}
