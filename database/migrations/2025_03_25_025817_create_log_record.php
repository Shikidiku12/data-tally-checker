<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_record', function (Blueprint $table) {
            $table->id();
            $table->string('request_body', length:500)->nullable();
            $table->string('meta_data', length:1000)->nullable();
            $table->string('response_body', length:500)->nullable();
            $table->integer('status')->nullable();
            $table->string('log_message', length:500)->nullable();
            $table->string('log_ticket', length:125)->nullable();
            $table->string('platform', length:45)->nullable();
            $table->string('endpoint', length:125);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_record');
    }
};
