<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    ];
}
