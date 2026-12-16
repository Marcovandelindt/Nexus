<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ps_trophies', function (Blueprint $table) {
            $table->id();
            $table->char('ulid', 26)->unique();
            $table->foreignId('game_id')->constrained('ps_games')->cascadeOnDelete();
            $table->unsignedSmallInteger('external_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type', 10); // platinum, gold, silver, bronze
            $table->string('icon_url')->nullable();
            $table->decimal('earned_rate', 5, 2)->nullable();
            $table->boolean('earned')->default(false);
            $table->dateTime('earned_at')->nullable();
            $table->timestamps();

            $table->unique(['game_id', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ps_trophies');
    }
};
