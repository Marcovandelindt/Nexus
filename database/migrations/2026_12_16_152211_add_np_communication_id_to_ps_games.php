<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ps_games', function (Blueprint $table) {
            $table->string('np_communication_id')->nullable()->after('cover_path');
        });
    }

    public function down(): void
    {
        Schema::table('ps_games', function (Blueprint $table) {
            $table->dropColumn('np_communication_id');
        });
    }
};
