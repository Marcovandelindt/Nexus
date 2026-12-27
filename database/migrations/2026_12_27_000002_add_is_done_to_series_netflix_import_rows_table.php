<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('series_netflix_import_rows', function (Blueprint $table) {
            $table->boolean('is_done')->default(false)->after('episode_id');
        });
    }

    public function down(): void
    {
        Schema::table('series_netflix_import_rows', function (Blueprint $table) {
            $table->dropColumn('is_done');
        });
    }
};
