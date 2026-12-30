<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ps_games', function (Blueprint $table): void {
            $table->date('story_completed_at')->nullable()->after('is_hidden');
            $table->unsignedInteger('story_completion_minutes')->nullable()->after('story_completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('ps_games', function (Blueprint $table): void {
            $table->dropColumn(['story_completed_at', 'story_completion_minutes']);
        });
    }
};
