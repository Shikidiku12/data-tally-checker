<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImsRoundHistory extends Model
{
    use HasFactory;

    protected $table = 'ims_round_history';

    protected $fillable = [
        'player_name',
        'ims_game_name',
        'round_code',
        'bet',
        'win',
        'prog_bet',
        'prog_win',
        'completion_date',
        'currency',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
