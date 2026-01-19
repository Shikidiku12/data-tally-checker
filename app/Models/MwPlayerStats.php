<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MwPlayerStats extends Model
{
    use HasFactory;

    protected $table = 'mw_player_stats';

    protected $fillable = [
        'currency',
        'player_name',
        'player_count',
        'game_count',
        'net_gaming',
        'bet',
        'win',
        'refund',
        'free_spin_bet',
        'free_spin_win',
        'golden_chip_bet',
        'golden_chip_win',
        'prog_bet',
        'prog_win',
        'game_date',
    ];
}
