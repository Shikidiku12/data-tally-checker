<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class test_mw_api_call extends TestCase
{
    /**
     * A basic feature test example.
     */
    // public function test_daily_report(): void
    // {
    //     $response = $this->get('/api/test/mw-daily-report-call');

    //     $response->dump();
    //     $response->assertStatus(200);
    // }

    // public function test_player_game_transaction(): void
    // {
    //     $response = $this->get('/api/test/mw-player-game-transaction-call');

    //     $response->dump();
    //     $response->assertStatus(200);
    // }


    public function test_comparison(): void
    {
        $response = $this->get('/api/schedule');

        $response->dump();
        $response->assertStatus(200);
    }
}
