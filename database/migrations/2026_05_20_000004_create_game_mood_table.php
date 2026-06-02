<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_mood', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mood_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['game_id', 'mood_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_mood');
    }
};
