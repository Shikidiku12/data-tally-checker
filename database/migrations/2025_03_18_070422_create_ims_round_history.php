<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ims_round_history', function (Blueprint $table) {
            $table->id();
            $table->string("player_name", length: 250);
            $table->string("ims_game_name", length: 250);
            $table->unsignedBigInteger("mw_game_code_id")->nullable();
            $table->foreign("mw_game_code_id")->references('id')->on('game');
            $table->string("round_code", length: 125);
            $table->string("currency", length: 45);
            $table->decimal('bet', total: 10, places: 4);
            $table->decimal('win', total: 10, places: 4);
            $table->decimal('prog_bet', total: 10, places: 4);
            $table->decimal('prog_win', total: 10, places: 4);
            $table->dateTime('completion_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ims_round_history');
    }
};
