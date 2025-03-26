<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImsAggregatedStatistics extends Model
{
    use HasFactory;

    protected $table = 'ims_aggregated_statistics';

    protected $fillable = [
        'player_name',
        'ims_game_name',
        'bet',
        'win',
        'prog_bet',
        'prog_win',
        'game_date',
        'currency',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
