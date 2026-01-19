<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mw_player_stats', function (Blueprint $table) {
            $table->id();
            $table->string("currency", length: 45);
            // Update this to required
            $table->string("player_name", length: 45)->nullable();
            // Once daily report with player name is available remove the player_count
            $table->integer('player_count');
            $table->integer('game_count');
            $table->decimal('net_gaming', total: 40, places: 4);
            $table->decimal('bet', total: 40, places: 4);
            $table->decimal('win', total: 40, places: 4);
            $table->decimal('refund', total: 40, places: 4);
            $table->decimal('free_spin_bet', total: 20, places: 4);
            $table->decimal('free_spin_win', total: 20, places: 4);
            $table->decimal('golden_chip_bet', total: 20, places: 4);
            $table->decimal('golden_chip_win', total: 20, places: 4);
            $table->decimal('prog_bet', total: 20, places: 4);
            $table->decimal('prog_win', total: 20, places: 4);
            $table->dateTime('game_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mw_player_stats');
    }
};
