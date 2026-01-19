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
        Schema::create('ims_player_stats', function (Blueprint $table) {
            $table->id();
            $table->string("player_name", length: 250);
            // $table->string("ims_game_name", length: 250);
            // $table->unsignedBigInteger("mw_game_code_id")->nullable();
            // $table->foreign("mw_game_code_id")->references('id')->on('game');
            $table->string("currency", length: 45);
            $table->decimal('house_earning', total: 40, places: 4);
            $table->decimal('bet', total: 40, places: 4);
            $table->decimal('win', total: 40, places: 4);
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
        Schema::dropIfExists('ims_player_stats');
    }
};
