<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('series_episodes', function (Blueprint $table) {
            $table->unsignedSmallInteger('runtime')->nullable()->after('still_path');
        });
    }

    public function down(): void
    {
        Schema::table('series_episodes', function (Blueprint $table) {
            $table->dropColumn('runtime');
        });
    }
};
